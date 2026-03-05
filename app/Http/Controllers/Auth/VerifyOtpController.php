<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifyOtpController extends Controller
{
    public function show()
    {
        if (!session('phone_verified')) {
            return redirect()->route('verification.phone.show');
        }

        $userId = session('auth_user_id') ?? session('registration_user_id');
        if (!$userId) {
            return redirect('/');
        }

        return view('auth.verify-otp', ['user_id' => $userId]);
    }

    public function generateSecret()
    {
        $userId = session('auth_user_id') ?? session('registration_user_id');
        if (!$userId) {
            return back()->with('error', 'Session expirée');
        }

        $user = User::find($userId);
        
        // Générer un secret pour l'authentificateur
        $secret = $this->generateBase32Secret();
        
        // Sauvegarder le secret temporairement en session
        session(['temp_secret' => $secret]);

        // Générer un QR code pour l'authentificateur
        $qrCode = $this->generateQRCode($user->email, $secret);

        return response()->json([
            'secret' => $secret,
            'qr_code' => $qrCode,
        ]);
    }

    public function verify(Request $request)
    {
        if (!session('phone_verified')) {
            return back()->with('error', 'Veuillez d\'abord vérifier votre téléphone');
        }

        $validated = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $userId = session('auth_user_id') ?? session('registration_user_id');
        if (!$userId) {
            return back()->with('error', 'Session expirée');
        }

        $secret = session('temp_secret');
        if (!$secret) {
            return back()->with('error', 'Session expirée');
        }

        // Vérifier le code TOTP
        if (!$this->verifyTOTP($secret, $validated['code'])) {
            return back()->with('error', 'Code d\'authentification invalide');
        }

        // Sauvegarder le secret dans la base de données
        $user = User::find($userId);
        $user->twoFactorAuthentication()->update([
            'authenticator_app_secret' => $secret,
            'is_enabled' => true,
        ]);

        // Générer les codes de sauvegarde
        $backupCodes = $this->generateBackupCodes();
        $user->twoFactorAuthentication()->update([
            'backup_codes' => json_encode($backupCodes),
        ]);

        // Nettoyer la session
        session()->forget(['temp_secret', 'email_verified', 'phone_verified', 'auth_user_id', 'registration_user_id']);

        // Connecter l'utilisateur
        Auth::login($user);

        return redirect()->route('dashboard')->with('success', 'Authentification à trois facteurs activée avec succès!');
    }

    private function generateBase32Secret()
    {
        $alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
        $secret = '';
        for ($i = 0; $i < 32; $i++) {
            $secret .= $alphabet[random_int(0, strlen($alphabet) - 1)];
        }
        return $secret;
    }

    private function base32Decode($encoded)
    {
        $base32chars = "ABCDEFGHIJKLMNOPQRSTUVWXYZ234567";
        $bits = "";
        for ($i = 0; $i < strlen($encoded); $i++) {
            $val = strpos($base32chars, $encoded[$i]);
            $bits .= sprintf("%05b", $val);
        }
        $decoded = "";
        for ($i = 0; $i + 8 <= strlen($bits); $i += 8) {
            $decoded .= chr(bindec(substr($bits, $i, 8)));
        }
        return $decoded;
    }

    private function verifyTOTP($secret, $code)
    {
        $timeWindow = 1;
        $currentTime = floor(time() / 30);

        for ($i = -$timeWindow; $i <= $timeWindow; $i++) {
            $expectedCode = $this->generateTOTPCode($secret, $currentTime + $i);
            if ($expectedCode == $code) {
                return true;
            }
        }

        return false;
    }

    private function generateTOTPCode($secret, $time)
    {
        $secretBytes = $this->base32Decode($secret);
        $timeBytes = pack('N*', 0) . pack('N', $time);
        $hash = hash_hmac('sha1', $timeBytes, $secretBytes, true);
        $offset = ord($hash[19]) & 0xf;
        $hashPart = substr($hash, $offset, 4);
        $value = unpack('N', $hashPart)[1] & 0x7fffffff;
        $code = $value % 1000000;
        return str_pad($code, 6, '0', STR_PAD_LEFT);
    }

    private function generateQRCode($email, $secret)
    {
        // Simple simulation - en production, utiliser une vraie bibliotèque comme 'paragonie/sodium_compat'
        $otpauthUrl = "otpauth://totp/SmartStock:$email?secret=$secret&issuer=SmartStock";
        
        // Générer un faux QR code SVG pour la démo
        return "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='200' height='200'%3E%3Crect fill='white' width='200' height='200'/%3E%3Ctext x='10' y='100' font-size='12' fill='black'%3E$secret%3C/text%3E%3C/svg%3E";
    }

    private function generateBackupCodes()
    {
        $codes = [];
        for ($i = 0; $i < 10; $i++) {
            $codes[] = strtoupper(bin2hex(random_bytes(4)));
        }
        return $codes;
    }
}

