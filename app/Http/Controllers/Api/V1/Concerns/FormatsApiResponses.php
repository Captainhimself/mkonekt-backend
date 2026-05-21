<?php

namespace App\Http\Controllers\Api\V1\Concerns;

use App\Models\User;

trait FormatsApiResponses
{
    protected function ok(array $payload = [], int $status = 200)
    {
        return response()->json($payload, $status);
    }

    protected function userPayload(User $user): array
    {
        return [
            'id' => (string) $user->id,
            'name' => $user->name,
            'phone' => $user->phone,
            'email' => $user->email,
            'role' => $user->role ?: 'farmer',
            'avatar_url' => $user->avatar_url,
            'location' => $user->location,
            'language' => $user->language ?: 'sw',
            'is_verified' => (bool) $user->is_verified,
            'created_at' => optional($user->created_at)->toIso8601String(),
        ];
    }
}
