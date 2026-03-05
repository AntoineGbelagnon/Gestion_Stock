<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class VerifyEmailController extends Controller
{
    public function show()
    {
        $userId = session('auth_user_id') ?? session('registration_user_id');
        if (!$userId) {
            return redirect('/');
        }

        return view('auth.verify-email', ['user_id' => $userId]);
    }

    public function sendOtp(Request $request)
{
    // accept user_id from JSON body or session fallback
    $userId = $request->input('user_id') ?? session('auth_user_id') ?? session('registration_user_id');
    if (!$userId) {
        return response()->json(['error' => 'Session expirée ou identifiant manquant'], 422);
    }

    $user = User::find($userId);
    if (!$user) {
        \Log::warning('Utilisateur introuvable dans sendOtp', ['user_id' => $userId]);
        return response()->json(['error' => 'Utilisateur non trouvé'], 422);
    }

    $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

    $user->twoFactorAuthentication()->update([
        'otp_code' => $otp,
        'otp_expires_at' => now()->addMinutes(10),
        'attempts' => 0,
    ]);

    \Log::info("OTP Email envoyé à {$user->email}", ['otp' => $otp]);

    try {
        Mail::raw("Votre code de vérification SmartStock Pro est: $otp\n\nCe code expire dans 10 minutes.", function ($message) use ($user) {
            $message->to($user->email)->subject('Code OTP - SmartStock Pro');
        });
    } catch (\Exception $e) {
        \Log::error('Erreur envoi OTP email', ['error' => $e->getMessage()]);
        return response()->json(['error' => 'Erreur envoi email: ' . $e->getMessage()], 500);
    }

    return response()->json([
        'success' => true,
        'message' => "Code envoyé à {$user->email}",
        'otp' => config('app.debug') ? $otp : null, // visible seulement en dev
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

        // Marquer l'email comme vérifié
        $twoFactor->update([
            'email_verified_at' => now(),
            'otp_code' => null,
        ]);

        session(['email_verified' => true]);
        return redirect()->route('verification.phone.show');
    }
}

