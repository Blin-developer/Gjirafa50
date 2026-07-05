<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Mail\CustomVerifyEmailMail;
use App\Mail\CustomResetPasswordMail;
use App\Mail\AdminTwoFactorMail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Carbon\Carbon;

class AuthController extends Controller
{
    /** Show Login Page */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('products.index');
        }
        return view('auth.login');
    }

    /** Handle Login Request */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required'    => __('E-mail është i detyrueshëm.'),
            'email.email'       => __('Ju lutem shkruani një e-mail të saktë.'),
            'password.required' => __('Fjalëkalimi është i detyrueshëm.'),
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            // Check if email is verified
            if (!$user->hasVerifiedEmail()) {
                Auth::logout();
                
                // Generate link to let them verify or resend
                $verificationUrl = URL::temporarySignedRoute(
                    'verification.verify',
                    Carbon::now()->addMinutes(60),
                    ['id' => $user->id, 'hash' => sha1($user->email)]
                );

                // Send the verification email automatically
                try {
                    Mail::to($user->email)->send(new CustomVerifyEmailMail($user, $verificationUrl));
                } catch (\Exception $e) {
                    \Log::error('Failed to send verification email on login: ' . $e->getMessage());
                }

                return redirect()->route('login')
                    ->withErrors(['email' => __('Duhet të verifikoni e-mailin tuaj para se të kyçeni. Kontrolloni postën elektronike, një link i ri verifikimi u dërgua.')])
                    ->with('verification_url', $verificationUrl)
                    ->with('unverified_email', $user->email)
                    ->onlyInput('email');
            }

            // Admin 2FA: Generate and send code
            if ($user->isAdmin()) {
                $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
                $user->two_factor_code = Hash::make($code);
                $user->two_factor_expires_at = Carbon::now()->addMinutes(15);
                $user->save();

                // Clear any previous 2FA session flag
                $request->session()->forget('admin_2fa_verified');

                // Send 2FA code via email
                Mail::to($user->email)->send(new AdminTwoFactorMail($user, $code));

                return redirect()->route('admin.2fa.show')
                    ->with('info', __('Një kod sigurie u dërgua në e-mailin tuaj.'));
            }

            return redirect()->intended(route('products.index'))
                ->with('success', 'Mirëseerdhët përsëri, ' . $user->name . '!');
        }

        return back()->withErrors([
            'email' => __('Të dhënat nuk përputhen me regjistrimet tona.'),
        ])->onlyInput('email');
    }

    /** Show Register Page */
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('products.index');
        }
        return view('auth.register');
    }

    /** Handle Register Request */
    public function register(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'name.required'      => __('Emri dhe mbiemri është i detyrueshëm.'),
            'email.required'     => __('E-mail është i detyrueshëm.'),
            'email.email'        => __('Ju lutem shkruani një e-mail të saktë.'),
            'email.unique'       => __('Ky e-mail është i regjistruar më parë.'),
            'password.required'  => __('Fjalëkalimi është i detyrueshëm.'),
            'password.min'       => __('Fjalëkalimi duhet të jetë së paku 8 karaktere.'),
            'password.confirmed' => __('Konfirmimi i fjalëkalimit nuk përputhet.'),
        ]);

        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'is_admin' => $request->has('is_admin'),
        ]);

        // Generate a signed verification URL valid for 60 minutes
        $verificationUrl = URL::temporarySignedRoute(
            'verification.verify',
            Carbon::now()->addMinutes(60),
            ['id' => $user->id, 'hash' => sha1($user->email)]
        );

        // Send the verification email
        Mail::to($user->email)->send(new CustomVerifyEmailMail($user, $verificationUrl));

        return redirect()->route('login')
            ->with('success', __('Llogaria u krijua! Ju lutem kontrolloni e-mailin tuaj për ta verifikuar llogarinë.'))
            ->with('verification_url', $verificationUrl)
            ->with('unverified_email', $user->email);
    }

    /** Handle email verification link click */
    public function verifyEmail(Request $request, $id, $hash)
    {
        $user = User::findOrFail($id);

        if (!hash_equals(sha1($user->email), $hash)) {
            abort(403, __('Link verifikimi i pavlefshëm.'));
        }

        if (!$user->hasVerifiedEmail()) {
            $user->markEmailAsVerified();
        }

        Auth::login($user);

        return redirect()->route('products.index')
            ->with('success', __('E-mail adresa u verifikua me sukses! Mirëseerdhët, :name!', ['name' => $user->name]));
    }

    /** Resend verification email */
    public function resendVerification(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if ($user && !$user->hasVerifiedEmail()) {
            $verificationUrl = URL::temporarySignedRoute(
                'verification.verify',
                Carbon::now()->addMinutes(60),
                ['id' => $user->id, 'hash' => sha1($user->email)]
            );
            Mail::to($user->email)->send(new CustomVerifyEmailMail($user, $verificationUrl));
            
            session()->flash('verification_url', $verificationUrl);
            session()->flash('unverified_email', $user->email);
        }

        return back()->with('success', __('Nëse llogaria ekziston, një e-mail verifikimi u dërgua.'));
    }

    // ── Password Reset ──────────────────────────────────────────────────

    /** Show Forgot Password Page */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /** Send Reset Link */
    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => __('E-mail është i detyrueshëm.'),
            'email.email'    => __('Ju lutem shkruani një e-mail të saktë.'),
        ]);

        $user = User::where('email', $request->email)->first();

        if ($user) {
            $token = Str::random(64);

            // Delete any existing tokens for this user
            DB::table('password_reset_tokens')->where('email', $user->email)->delete();

            // Insert new token
            DB::table('password_reset_tokens')->insert([
                'email'      => $user->email,
                'token'      => Hash::make($token),
                'created_at' => Carbon::now(),
            ]);

            $resetUrl = route('password.reset', ['token' => $token, 'email' => $user->email]);

            Mail::to($user->email)->send(new CustomResetPasswordMail($user->email, $token, $resetUrl));
        }

        // Always show the same message (to prevent email enumeration)
        return back()->with('success', __('Nëse llogaria ekziston, një link rikuperimi u dërgua në e-mailin tuaj.'));
    }

    /** Show Reset Password Page */
    public function showResetPassword(Request $request, $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->email,
        ]);
    }

    /** Handle Reset Password */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'token'    => 'required',
            'email'    => 'required|email',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'email.required'     => __('E-mail është i detyrueshëm.'),
            'password.required'  => __('Fjalëkalimi i ri është i detyrueshëm.'),
            'password.min'       => __('Fjalëkalimi duhet të jetë së paku 8 karaktere.'),
            'password.confirmed' => __('Konfirmimi i fjalëkalimit nuk përputhet.'),
        ]);

        $record = DB::table('password_reset_tokens')->where('email', $request->email)->first();

        if (!$record || !Hash::check($request->token, $record->token)) {
            return back()->withErrors(['email' => __('Token-i i rikuperimit është i pavlefshëm ose ka skaduar.')]);
        }

        // Check if token is expired (60 min)
        if (Carbon::parse($record->created_at)->addMinutes(60)->isPast()) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['email' => __('Token-i i rikuperimit ka skaduar. Ju lutem kërkoni një link të ri.')]);
        }

        $user = User::where('email', $request->email)->first();
        if (!$user) {
            return back()->withErrors(['email' => __('Përdoruesi nuk u gjet.')]);
        }

        $user->password = Hash::make($request->password);
        $user->save();

        // Delete used token
        DB::table('password_reset_tokens')->where('email', $request->email)->delete();

        return redirect()->route('login')
            ->with('success', __('Fjalëkalimi u ndryshua me sukses! Tani mund të kyçeni.'));
    }

    // ── Admin 2FA ────────────────────────────────────────────────────────

    /** Show 2FA verification form */
    public function show2FA()
    {
        if (!Auth::check() || !Auth::user()->isAdmin()) {
            return redirect()->route('login');
        }

        // If already verified, skip
        if (session('admin_2fa_verified')) {
            return redirect()->route('products.index');
        }

        return view('auth.verify-2fa');
    }

    /** Verify 2FA code */
    public function verify2FA(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
        ], [
            'code.required' => __('Kodi i sigurisë është i detyrueshëm.'),
            'code.size'     => __('Kodi duhet të jetë 6 shifra.'),
        ]);

        $user = Auth::user();

        if (!$user || !$user->isAdmin()) {
            return redirect()->route('login');
        }

        // Check expiry
        if (Carbon::parse($user->two_factor_expires_at)->isPast()) {
            Auth::logout();
            return redirect()->route('login')
                ->withErrors(['email' => __('Kodi i sigurisë ka skaduar. Ju lutem kyçuni përsëri.')]);
        }

        // Check code
        if (!Hash::check($request->code, $user->two_factor_code)) {
            return back()->withErrors(['code' => __('Kodi i sigurisë nuk është i saktë.')]);
        }

        // Mark as verified in session
        $request->session()->put('admin_2fa_verified', true);

        // Clear the code from DB
        $user->two_factor_code = null;
        $user->two_factor_expires_at = null;
        $user->save();

        return redirect()->route('products.index')
            ->with('success', __('Mirëseerdhët përsëri, :name! Verifikimi 2FA u krye me sukses.', ['name' => $user->name]));
    }

    /** Handle Logout */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('products.index')
            ->with('success', __('Ju u çkyçët me sukses.'));
    }
}
