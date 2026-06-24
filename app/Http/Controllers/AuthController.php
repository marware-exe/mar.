<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\VerificationCode;
use App\Mail\VerificationCodeMail;
use App\Mail\PasswordResetCodeMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Carbon;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $user = Auth::user();
            
            if (is_null($user->email_verified_at)) {
                Auth::logout();
                
                // Resend code
                $code = strval(rand(100000, 999999));
                VerificationCode::where('email', $user->email)->where('type', 'verification')->delete();
                VerificationCode::create([
                    'email' => $user->email,
                    'code' => $code,
                    'type' => 'verification',
                    'expires_at' => Carbon::now()->addMinutes(15),
                ]);

                Mail::to($user->email)->send(new \App\Mail\VerificationCodeEmail($code));

                return redirect()->route('auth.verify')
                    ->with('email', $user->email)
                    ->with('error', __('Your email is not verified yet. A new verification code has been sent to your email.'));
            }

            $request->session()->regenerate();

            // Set login toast
            Session::flash('toast', [
                'type' => 'success',
                'message' => __("You're logged in!"),
            ]);

            return redirect()->intended(route('home'));
        }

        return back()->withErrors([
            'email' => __('The provided credentials do not match our records.'),
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string',
            'role' => 'required|string|in:customer,seller',
            'store_name' => 'required_if:role,seller|nullable|string|max:255|unique:seller_profiles,store_name',
            'description' => 'required_if:role,seller|nullable|string',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
        ]);

        if ($request->role === 'seller') {
            $user->assignRole('seller');
            
            \App\Models\SellerProfile::create([
                'user_id' => $user->id,
                'store_name' => $request->store_name,
                'store_slug' => \Illuminate\Support\Str::slug($request->store_name),
                'description' => $request->description,
                'status' => 'pending',
            ]);
        } else {
            $user->assignRole('customer');
        }

        // Send code
        $code = strval(rand(100000, 999999));
        VerificationCode::create([
            'email' => $user->email,
            'code' => $code,
            'type' => 'verification',
            'expires_at' => Carbon::now()->addMinutes(15),
        ]);

        Mail::to($user->email)->send(new \App\Mail\VerificationCodeEmail($code));

        return redirect()->route('auth.verify')
            ->with('email', $user->email)
            ->with('status', __('Registration successful! Verification code sent to email.'));
    }

    public function showVerify()
    {
        $email = session('email') ?? request('email');
        if (!$email) {
            return redirect()->route('auth.login');
        }
        return view('auth.verify', ['email' => $email]);
    }

    public function verify(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'code' => 'required|string|size:6',
        ]);

        $record = VerificationCode::where('email', $request->email)
            ->where('code', $request->code)
            ->where('type', 'verification')
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$record) {
            return back()->with('email', $request->email)->withErrors(['code' => __('Invalid or expired verification code.')]);
        }

        $user = User::where('email', $request->email)->first();
        if ($user) {
            $user->email_verified_at = Carbon::now();
            $user->save();
            
            Auth::login($user);
            $record->delete();

            Session::flash('toast', [
                'type' => 'success',
                'message' => __("You're logged in!"),
            ]);

            return redirect()->route('home');
        }

        return redirect()->route('auth.login')->with('error', __('User not found.'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        Session::flash('toast', [
            'type' => 'info',
            'message' => __('Logged out successfully.'),
        ]);

        return redirect()->route('home');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function sendPasswordResetCode(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']);

        $code = strval(rand(100000, 999999));
        VerificationCode::where('email', $request->email)->where('type', 'password_reset')->delete();
        VerificationCode::create([
            'email' => $request->email,
            'code' => $code,
            'type' => 'password_reset',
            'expires_at' => Carbon::now()->addMinutes(15),
        ]);

        Mail::to($request->email)->send(new PasswordResetCodeMail($code));

        return redirect()->route('auth.reset-password')
            ->with('email', $request->email)
            ->with('status', __('Verification code sent to email.'));
    }

    public function showResetPassword()
    {
        $email = session('email') ?? request('email');
        if (!$email) {
            return redirect()->route('auth.forgot-password');
        }
        return view('auth.reset-password', ['email' => $email]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email',
            'code' => 'required|string|size:6',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $record = VerificationCode::where('email', $request->email)
            ->where('code', $request->code)
            ->where('type', 'password_reset')
            ->where('expires_at', '>', Carbon::now())
            ->first();

        if (!$record) {
            return back()->with('email', $request->email)->withErrors(['code' => __('Invalid or expired verification code.')]);
        }

        $user = User::where('email', $request->email)->first();
        $user->password = Hash::make($request->password);
        $user->save();

        $record->delete();

        return redirect()->route('auth.login')->with('status', __('Password reset successful! You can now log in.'));
    }
}
