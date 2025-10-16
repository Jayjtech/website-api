<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    private const TOKEN_TTL_SECONDS = 60 * 60 * 24 * 7;

    public function login(Request $request)
    {
        try {
            $credentials = $request->validate([
                'email' => 'required|email',
                'password' => 'required|string',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $this->flattenValidationErrors($e),
            ], 400);
        }

        $user = User::where('email', $credentials['email'])
            ->where('is_admin', true)
            ->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid credentials.',
            ], 401);
        }

        $token = $this->encodeJwt([
            'iss' => config('app.url'),
            'sub' => $user->id,
            'email' => $user->email,
            'iat' => now()->timestamp,
            'exp' => now()->addSeconds(self::TOKEN_TTL_SECONDS)->timestamp,
            'role' => 'admin',
        ]);

        return response()->json([
            'status' => 'success',
            'token' => $token,
            'expires_in' => self::TOKEN_TTL_SECONDS,
        ]);
    }

    public function resetPassword(Request $request)
    {
        try {
            $payload = $request->validate([
                'old_password' => 'required|string',
                'new_password' => 'required|string|min:8',
            ]);
        } catch (ValidationException $e) {
            return response()->json([
                'status' => 'error',
                'message' => $this->flattenValidationErrors($e),
            ], 400);
        }

        $token = $this->extractBearerToken($request->header('Authorization'));

        if (!$token) {
            return response()->json([
                'status' => 'error',
                'message' => 'Authorization token missing.',
            ], 401);
        }

        try {
            $decoded = $this->decodeJwt($token);
        } catch (Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
            ], 401);
        }

        $user = User::where('id', $decoded['sub'] ?? null)
            ->where('is_admin', true)
            ->first();

        if (!$user || !Hash::check($payload['old_password'], $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid credentials.',
            ], 401);
        }

        $user->password = Hash::make($payload['new_password']);
        $user->save();

        return response()->json([
            'status' => 'success',
            'message' => 'Password updated successfully.',
        ]);
    }

    private function flattenValidationErrors(ValidationException $e): string
    {
        $message = '';
        foreach ($e->errors() as $fieldErrors) {
            foreach ($fieldErrors as $err) {
                $message .= $err . ' | ';
            }
        }

        return rtrim($message, ' | ');
    }

    private function encodeJwt(array $payload): string
    {
        $header = ['alg' => 'HS256', 'typ' => 'JWT'];

        $segments = [
            $this->base64UrlEncode(json_encode($header)),
            $this->base64UrlEncode(json_encode($payload)),
        ];

        $signature = hash_hmac('sha256', implode('.', $segments), $this->getJwtSecret(), true);
        $segments[] = $this->base64UrlEncode($signature);

        return implode('.', $segments);
    }

    private function decodeJwt(string $token): array
    {
        $segments = explode('.', $token);
        if (count($segments) !== 3) {
            throw new Exception('Invalid token structure.');
        }

        [$encodedHeader, $encodedPayload, $encodedSignature] = $segments;

        $header = json_decode($this->base64UrlDecode($encodedHeader), true);
        $payload = json_decode($this->base64UrlDecode($encodedPayload), true);
        $signature = $this->base64UrlDecode($encodedSignature);

        if (($header['alg'] ?? null) !== 'HS256') {
            throw new Exception('Unsupported token algorithm.');
        }

        $expected = hash_hmac('sha256', $encodedHeader . '.' . $encodedPayload, $this->getJwtSecret(), true);

        if (!hash_equals($expected, $signature)) {
            throw new Exception('Token signature mismatch.');
        }

        if (!isset($payload['exp']) || now()->timestamp >= $payload['exp']) {
            throw new Exception('Token has expired.');
        }

        return $payload;
    }

    private function getJwtSecret(): string
    {
        $secret = env('JWT_SECRET');

        if ($secret) {
            return $secret;
        }

        $appKey = config('app.key');

        if (Str::startsWith($appKey, 'base64:')) {
            return base64_decode(substr($appKey, 7));
        }

        return $appKey;
    }

    private function base64UrlEncode(string $value): string
    {
        return rtrim(strtr(base64_encode($value), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $value): string
    {
        $remainder = strlen($value) % 4;
        if ($remainder) {
            $value .= str_repeat('=', 4 - $remainder);
        }

        return base64_decode(strtr($value, '-_', '+/'));
    }

    private function extractBearerToken(?string $authorizationHeader): ?string
    {
        if (!$authorizationHeader || !Str::startsWith($authorizationHeader, 'Bearer ')) {
            return null;
        }

        return trim(substr($authorizationHeader, 7));
    }
}
