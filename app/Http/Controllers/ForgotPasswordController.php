<?php

namespace App\Http\Controllers;


use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use App\Notifications\ResetPasswordOtpNotification;

class ForgotPasswordController extends Controller
{
    
    public function sendResetLink1(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
                    ? response()->json(['message' => __($status)], 200)
                    : response()->json(['message' => __($status)], 400);
    }


public function sendResetLink(Request $request)
{
    $request->validate(['email' => 'required|email']);

    $user = User::where('email', $request->email)->first();

    if (! $user) {
        return response()->json(['message' => 'User not found'], 404);
    }

    
    $otp = rand(10000, 99999);

    
    Cache::put('password_reset_'.$user->id, $otp, now()->addMinutes(10));

  
    $user->notify(new ResetPasswordOtpNotification($otp));

    return response()->json(['message' => 'Reset code sent to your email.'], 200);
}

    
   /* public function resetPassword(Request $request)
    {
    

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function ($user, $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();
            }
        );

        return $status === Password::PASSWORD_RESET
                    ? response()->json(['message' => 'Password reset successful.'])
                    : response()->json(['message' => __($status)], 400);
    }*/
public function resetPassword(Request $request)
{
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:6|confirmed',
    ]);

    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            $user->forceFill([
                'password' => Hash::make($password),
                'remember_token' => Str::random(60),
            ])->save();
        }
    );

    return $status === Password::PASSWORD_RESET
        ? response()->json(['message' => 'Password reset successfully.', 'status' => true])
        : response()->json(['message' => __($status), 'status' => false], 400);
}


}
