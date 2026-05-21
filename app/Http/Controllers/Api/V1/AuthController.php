<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Api\V1\Concerns\FormatsApiResponses;
use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    use FormatsApiResponses;

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30', 'unique:users,phone'],
            'email' => ['nullable', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'role' => ['nullable', 'string', Rule::in(['farmer', 'producer', 'buyer', 'seller', 'trader', 'transporter', 'expert', 'fisherman', 'livestock_keeper', 'admin'])],
            'location' => ['nullable', 'string', 'max:255'],
            'language' => ['nullable', 'string', 'max:5'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'email' => $validated['email'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'] ?? 'farmer',
            'location' => $validated['location'] ?? null,
            'language' => $validated['language'] ?? 'sw',
            'is_verified' => false,
        ]);

        $token = $user->createToken('mobile')->plainTextToken;

        return $this->ok([
            'message' => 'Usajili umefanikiwa.',
            'user' => $this->userPayload($user),
            'token' => $token,
        ], 201);
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'phone' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('phone', $validated['phone'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            throw ValidationException::withMessages([
                'phone' => ['Namba ya simu au nenosiri si sahihi.'],
            ]);
        }

        $token = $user->createToken('mobile')->plainTextToken;

        return $this->ok([
            'message' => 'Umeingia kikamilifu.',
            'user' => $this->userPayload($user),
            'token' => $token,
        ]);
    }

    public function sendOtp(Request $request)
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
            'purpose' => ['nullable', 'string', 'max:30'],
        ]);

        $code = (string) random_int(100000, 999999);

        OtpCode::create([
            'phone' => $validated['phone'],
            'code' => Hash::make($code),
            'purpose' => $validated['purpose'] ?? 'verify_phone',
            'expires_at' => now()->addMinutes(10),
        ]);

        $payload = [
            'message' => 'OTP imetengenezwa. Unganisha mtoa huduma wa SMS kwa production.',
        ];

        if (app()->environment('local')) {
            $payload['debug_otp'] = $code;
        }

        return $this->ok($payload);
    }

    public function verifyOtp(Request $request)
    {
        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:30'],
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $otp = OtpCode::where('phone', $validated['phone'])
            ->whereNull('verified_at')
            ->where('expires_at', '>=', now())
            ->latest()
            ->first();

        if (! $otp || ! Hash::check($validated['otp'], $otp->code)) {
            return $this->ok([
                'verified' => false,
                'message' => 'OTP si sahihi au muda wake umeisha.',
            ], 422);
        }

        $otp->update(['verified_at' => now()]);

        $user = User::where('phone', $validated['phone'])->first();
        if ($user) {
            $user->update([
                'phone_verified_at' => now(),
                'is_verified' => true,
            ]);
        }

        return $this->ok([
            'verified' => true,
            'message' => 'Namba ya simu imethibitishwa.',
        ]);
    }

    public function profile(Request $request)
    {
        return $this->ok(['user' => $this->userPayload($request->user())]);
    }

    public function updateProfile(Request $request)
    {
        $user = $request->user();
        $validated = $request->validate([
            'name' => ['sometimes', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'location' => ['nullable', 'string', 'max:255'],
            'avatar_url' => ['nullable', 'url', 'max:2048'],
            'language' => ['nullable', 'string', 'max:5'],
        ]);

        $user->update($validated);

        return $this->ok([
            'message' => 'Wasifu umesasishwa.',
            'user' => $this->userPayload($user->fresh()),
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return $this->ok(['message' => 'Umetoka kikamilifu.']);
    }
}
