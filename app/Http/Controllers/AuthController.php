<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect('/');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);


        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Kullanıcı giriş yaptığında ana sayfada son görülme zamanını anında aktif yap
            $user = Auth::user();
            $user->homepage_last_seen_at = now();
            $user->save();

            return redirect()->intended('/');
        }

        throw ValidationException::withMessages([
            'email' => trans('auth.failed'),
        ]);
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect('/');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'homepage_last_seen_at' => now(), // Kullanıcının anında aktif görünmesini sağlamak için
        ]);

        Auth::login($user);

        return redirect('/');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            $user->homepage_last_seen_at = null;
            $user->save();
        }

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    public function sendResetCode(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Bu e-posta adresiyle kayıtlı bir kullanıcı bulunamadı.',
            ]);
        }

        $code = rand(10000, 99999);

        session([
            'reset_email' => $request->email,
            'reset_code' => $code,
            'reset_code_expires_at' => now()->addMinutes(15),
            'reset_code_verified' => false,
        ]);

        Log::info("Password reset code for {$request->email}: {$code}");

        return response()->json([
            'success' => true,
            'code' => $code,
            'message' => 'Sıfırlama kodu oluşturuldu.',
        ]);
    }

    public function verifyResetCode(Request $request)
    {
        $request->validate([
            'code' => ['required', 'string', 'size:5'],
        ]);

        $sessionEmail = session('reset_email');
        $sessionCode = session('reset_code');
        $expiresAt = session('reset_code_expires_at');

        if (!$sessionEmail || !$sessionCode || !$expiresAt || now()->greaterThan($expiresAt)) {
            return response()->json([
                'success' => false,
                'message' => 'Sıfırlama kodunun süresi dolmuş veya geçersiz. Lütfen tekrar kod talep edin.',
            ]);
        }

        if ($request->code != $sessionCode) {
            return response()->json([
                'success' => false,
                'message' => 'Girdiğiniz kod hatalı. Lütfen kontrol edip tekrar deneyin.',
            ]);
        }

        session(['reset_code_verified' => true]);

        return response()->json([
            'success' => true,
            'message' => 'Kod başarıyla doğrulandı.',
        ]);
    }

    public function resetPassword(Request $request)
    {
        $sessionEmail = session('reset_email');
        $verified = session('reset_code_verified');

        if (!$sessionEmail || !$verified) {
            return response()->json([
                'success' => false,
                'message' => 'Yetkisiz işlem. Lütfen şifre sıfırlama adımlarını baştan takip edin.',
            ]);
        }

        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = User::where('email', $sessionEmail)->first();
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Kullanıcı bulunamadı.',
            ]);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // Şifre sıfırlama sürecine ait oturum verilerini temizle
        session()->forget(['reset_email', 'reset_code', 'reset_code_expires_at', 'reset_code_verified']);

        return response()->json([
            'success' => true,
            'message' => 'Şifreniz başarıyla sıfırlandı. Yeni şifrenizle giriş yapabilirsiniz.',
        ]);
    }

}
