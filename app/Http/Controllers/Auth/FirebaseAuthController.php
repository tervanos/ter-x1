<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class FirebaseAuthController extends Controller
{
    public function google(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id_token' => ['required', 'string'],
        ]);

        $apiKey = (string) config('services.firebase.api_key');
        if ($apiKey === '') {
            return response()->json(['message' => 'Firebase authentication is not configured.'], 503);
        }

        try {
            $response = Http::timeout(10)->post(
                'https://identitytoolkit.googleapis.com/v1/accounts:lookup?key='.urlencode($apiKey),
                ['idToken' => $validated['id_token']]
            );
        } catch (\Throwable) {
            return response()->json(['message' => 'Could not reach Google authentication service.'], 502);
        }

        if (! $response->successful()) {
            return response()->json(['message' => 'Invalid or expired Google sign-in token.'], 401);
        }

        $firebaseUser = $response->json('users.0');
        $uid = $firebaseUser['localId'] ?? null;
        $email = $firebaseUser['email'] ?? null;
        $name = $firebaseUser['displayName'] ?? ($email ? Str::before($email, '@') : 'Google User');
        $avatar = $firebaseUser['photoUrl'] ?? null;

        if (! $uid || ! $email) {
            return response()->json(['message' => 'Google account did not return a verified email address.'], 422);
        }

        $user = User::where('firebase_uid', $uid)
            ->orWhere('email', $email)
            ->first();

        if ($user) {
            if (! $user->is_active) {
                return response()->json(['message' => 'This account has been deactivated. Contact your administrator.'], 403);
            }

            $user->update([
                'firebase_uid' => $user->firebase_uid ?: $uid,
                'avatar_url' => $avatar ?: $user->avatar_url,
            ]);
        } else {
            $defaultRole = Role::where('slug', 'inspector')->first() ?? Role::first();

            $user = User::create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make(Str::random(32)),
                'firebase_uid' => $uid,
                'avatar_url' => $avatar,
                'role_id' => $defaultRole?->id,
                'job_title' => 'Visual QC Inspector',
                'is_active' => true,
            ]);
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        AuditLogger::log(
            'auth.firebase_google',
            'User',
            $user->id,
            $user->name.' signed in via Firebase Google Authentication.'
        );

        return response()->json([
            'redirect' => route('dashboard'),
        ]);
    }
}
