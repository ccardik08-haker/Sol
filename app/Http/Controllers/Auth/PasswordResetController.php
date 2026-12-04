<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PasswordResetController extends Controller
{
    public function showRequest()
    {
        return view('auth.forgot');
    }

    public function sendCode(Request $request)
    {
        $data = $request->validate([
            'identifier' => ['required', 'string', 'max:150'],
        ]);

        $identifier = trim($data['identifier']);
        $normalizedPhone = preg_replace('/[^0-9+]/', '', $identifier);

        $user = User::query()
            ->where('login', $identifier)
            ->orWhere('email', $identifier)
            ->orWhere('phone', $identifier)
            ->first();

        if (! $user && $normalizedPhone) {
            $user = User::where('phone', $normalizedPhone)->first();
        }

        if (! $user) {
            return back()->withInput()->withErrors([
                'identifier' => 'Пользователь с таким логином, телефоном или e-mail не найден.',
            ]);
        }

        $code = (string) random_int(100000, 999999);

        session([
            'password_reset.user_id' => $user->id,
            'password_reset.code' => $code,
            'password_reset.expires_at' => now()->addMinutes(15)->timestamp,
        ]);

        return redirect()->route('password.reset')
            ->with('success', 'Код восстановления сформирован.')
            ->with('demo_code', $code);
    }

    public function showReset()
    {
        if (! session('password_reset.user_id')) {
            return redirect()->route('password.forgot')
                ->withErrors(['identifier' => 'Сначала укажите логин, телефон или e-mail.']);
        }

        return view('auth.reset');
    }

    public function reset(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'size:6'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $userId = session('password_reset.user_id');
        $code = session('password_reset.code');
        $expiresAt = session('password_reset.expires_at');

        if (! $userId || ! $code || ! $expiresAt || now()->timestamp > $expiresAt) {
            return redirect()->route('password.forgot')
                ->withErrors(['identifier' => 'Сессия восстановления истекла. Запросите код заново.']);
        }

        if ($data['code'] !== $code) {
            return back()->withErrors(['code' => 'Неверный код подтверждения.']);
        }

        $user = User::find($userId);

        if (! $user) {
            return redirect()->route('password.forgot')
                ->withErrors(['identifier' => 'Пользователь не найден.']);
        }

        $user->update(['password' => Hash::make($data['password'])]);

        session()->forget('password_reset');

        return redirect()->route('login')
            ->with('success', 'Пароль изменён. Войдите с новым паролем.');
    }
}
