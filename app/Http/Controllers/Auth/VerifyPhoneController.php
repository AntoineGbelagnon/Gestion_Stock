<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class VerifyPhoneController extends Controller
{
    public function show()
    {
        $userId = session('auth_user_id') ?? session('registration_user_id');
        if (!$userId) {
            return redirect('/');
        }

        return view('auth.verify-phone', ['user_id' => $userId]);
    }

    public function sendSms(Request $request)
{
    $userId = $request->input('user_id') ?? session('auth_user_id') ?? session('registration_user_id');
    if (!$userId) {
        return response()->json(['error' => 'Session expirée ou identifiant manquant'], 422);
    }

    $user = User::find($userId);
    if (!$user) {
        \Log::warning('Utilisateur introuvable dans sendSms', ['user_id' => $userId]);
        return response()->json(['error' => 'Utilisateur non trouvé'], 422);
    }

    $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

    $user->twoFactorAuthentication()->update([
        'otp_code' => $otp,
        'otp_expires_at' => now()->addMinutes(10),
        'attempts' => 0,
    ]);

    \Log::info("OTP SMS envoyé à {$user->phone_number}", ['otp' => $otp]);

    // Intégrer votre service SMS ici (Twilio, Vonage, etc.)

    return response()->json([
        'success' => true,
        'message' => "Code envoyé au {$user->phone_number}",
        'otp' => config('app.debug') ? $otp : null,
    ]);
}

    public function verify(Request $request)
    {
        $validated = $request->validate([
            'otp' => ['required', 'digits:6'],
        ]);

        $userId = session('auth_user_id') ?? session('registration_user_id');
        if (!$userId) {
            return back()->with('error', 'Session expirée');
        }

        $user = User::find($userId);
        $twoFactor = $user->twoFactorAuthentication;

        // Vérifier si l'OTP n'a pas expiré
        if ($twoFactor->otp_expires_at < now()) {
            return back()->with('error', 'Code OTP expiré');
        }

        // Vérifier les tentatives
        if ($twoFactor->attempts >= 3) {
            return back()->with('error', 'Trop de tentatives, veuillez demander un nouveau code');
        }

        // Vérifier l'OTP
        if ($twoFactor->otp_code !== $validated['otp']) {
            $twoFactor->increment('attempts');
            return back()->with('error', 'Code OTP invalide');
        }

        // Marquer le téléphone comme vérifié
        $twoFactor->update([
            'phone_verified_at' => now(),
            'otp_code' => null,
        ]);

        session(['phone_verified' => true]);
        return redirect()->route('verification.otp.show');
    }
}

