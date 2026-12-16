<?php

declare(strict_types=1);

// Smoke test: Composer autoload, project autoloader and JwtManager round trip.
// Runs without a test framework; exits non-zero on the first failed check.

require_once dirname(__DIR__) . '/vendor/autoload.php';

spl_autoload_register(static function (string $class): void {
    if (str_starts_with($class, 'App\\')) {
        $file = dirname(__DIR__) . '/src/' . str_replace('\\', '/', substr($class, 4)) . '.php';
        if (is_file($file)) {
            require_once $file;
        }
    }
});

use App\Config\Config;
use App\Http\Exceptions\HttpException;
use App\Http\Request;
use App\Http\Response;
use App\Middleware\AuthMiddleware;
use App\Security\Jwt\InvalidJwtSecretException;
use App\Security\Jwt\JwtManager;

function check(bool $condition, string $message): void
{
    if (!$condition) {
        fwrite(STDERR, "FAIL: {$message}\n");
        exit(1);
    }
    echo "ok: {$message}\n";
}

// 48 bytes, long enough for HS256 with firebase/php-jwt 6 and 7. Test value only.
$manager = new JwtManager(str_repeat('t', 48), 3600, 'smoke-test');

$token = $manager->issueToken(['sub' => 42]);
$claims = $manager->validateToken($token);

check((int) $claims['sub'] === 42, 'token round trip keeps claims');
check($claims['iss'] === 'smoke-test', 'issuer claim is set');
check($claims['exp'] - $claims['iat'] === 3600, 'ttl is applied');

$rejected = false;
try {
    $manager->validateToken($token . 'x');
} catch (Throwable) {
    $rejected = true;
}
check($rejected, 'tampered token is rejected');

$tooShort = false;
try {
    new JwtManager(str_repeat('s', 31), 3600, 'smoke-test');
} catch (InvalidJwtSecretException) {
    $tooShort = true;
}
check($tooShort, 'too short secret raises InvalidJwtSecretException');

// Config must refuse to start without a usable JWT_SECRET (no insecure fallback).
$previousSecret = $_ENV['JWT_SECRET'] ?? null;
$previousDriver = $_ENV['DB_DRIVER'] ?? null;
$_ENV['DB_DRIVER'] = 'mysql'; // Config only builds the DSN; no connection is opened.

$configRejects = static function (?string $secret): bool {
    if ($secret === null) {
        unset($_ENV['JWT_SECRET']);
    } else {
        $_ENV['JWT_SECRET'] = $secret;
    }

    try {
        new Config(sys_get_temp_dir());
    } catch (RuntimeException) {
        return true;
    }

    return false;
};

check($configRejects(null), 'missing JWT_SECRET aborts startup');
check($configRejects(''), 'empty JWT_SECRET aborts startup');
check($configRejects(str_repeat('s', 31)), 'too short JWT_SECRET aborts startup');
check($configRejects('please-change-me-super-secret-key'), 'known example JWT_SECRET aborts startup');

$_ENV['JWT_SECRET'] = str_repeat('v', 48);
$validConfig = new Config(sys_get_temp_dir());
check($validConfig->get('jwt.secret') === str_repeat('v', 48), 'valid JWT_SECRET is accepted');

if ($previousSecret === null) {
    unset($_ENV['JWT_SECRET']);
} else {
    $_ENV['JWT_SECRET'] = $previousSecret;
}
if ($previousDriver === null) {
    unset($_ENV['DB_DRIVER']);
} else {
    $_ENV['DB_DRIVER'] = $previousDriver;
}

// AuthMiddleware: missing/invalid tokens are rejected, valid tokens pass through.
$auth = new AuthMiddleware($manager);
$next = static fn (Request $request): Response => new Response(
    json_encode(['sub' => $request->getAttribute('auth')['sub'] ?? null], JSON_THROW_ON_ERROR)
);

$statusFor = static function (Request $request) use ($auth, $next): ?int {
    try {
        $auth->process($request, $next);
    } catch (HttpException $exception) {
        return $exception->getStatusCode();
    }

    return null;
};

check($statusFor(Request::create('GET', '/api/v1/users')) === 401, 'missing Authorization header yields 401');
check(
    $statusFor(Request::create('GET', '/api/v1/users', [], ['Authorization' => 'Bearer not-a-token'])) === 401,
    'invalid token yields 401'
);
check(
    $statusFor(Request::create('GET', '/api/v1/users', [], ['Authorization' => 'Basic abc'])) === 401,
    'non-Bearer Authorization header yields 401'
);

$authenticated = $auth->process(
    Request::create('GET', '/api/v1/users', [], ['authorization' => 'Bearer ' . $token]),
    $next
);
check($authenticated->getStatusCode() === 200, 'valid token passes AuthMiddleware');
check(json_decode($authenticated->getBody(), true)['sub'] === 42, 'auth claims are attached to the request');
