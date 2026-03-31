<?php

namespace App\Http\Controllers;
require __DIR__.'/BaseController.php';
use App\Http\Controllers\API\BaseController as BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Subscription;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Models\PasswordResetCode;
use App\Http\Traits\GeneralTrait;
class AuthController extends Controller
{
    use GeneralTrait;

public function register(Request $request)
{
    try {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'         => 'required|email|unique:users',
            'password'      => 'required|min:6',
            'account_type'  => 'required|in:personal,business', 
        ]);

        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        $input['uuid'] = Str::uuid()->toString();
        $input['name'];

        $input['role_id'] = 2; 

        $user = User::create($input);
        $user->load('role');


        $success = [
            'name'         => $user->name,
            'token'        => $user->createToken('MyApp')->plainTextToken,
            'account_type' => $user->account_type,
            'uuid'         => $user->uuid,
            'role'         => $user->role ? $user->role->name : 'unknown',
        ];

        return $this->apiResponse($success, true, 'User registered successfully.', 200);

    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}
public function registerAdmin(Request $request)
{
    try {
        $request->validate([
            'name'        => 'required|string|max:255',
            'email'         => 'required|email|unique:users',
            'password'      => 'required|min:6',
            
        ]);

        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        $input['uuid'] = Str::uuid()->toString();
        $input['name'];
        $input['role_id'] = 1; 

        $user = User::create($input);
        $user->load('role');

        $success = [
            'name'         => $user->name,
            'token'        => $user->createToken('MyApp')->plainTextToken,
            'account_type' => $user->account_type,
            'uuid'         => $user->uuid,
            'role'         => $user->role ? $user->role->name : 'unknown',
        ];

        return $this->apiResponse($success, true, 'Admin registered successfully.', 200);

    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}


    public function login(Request $request)
    {
        try {
            $request->validate([
                'email'    => 'required|email',
                'password' => 'required|min:6',
            ]);

            $user = User::where('email', $request->email)->first();

            if (! $user || ! Hash::check($request->password, $user->password)) {
                return $this->apiResponse(null, false, 'Invalid credentials', 401);
            }
            $roleName = $user->role ? $user->role->name : 'unknown';
            $data = [
                'name'         => $user->name,
                'access_token' => $user->createToken('auth_token')->plainTextToken,
                'account_type' => $user->account_type,
                'role'      => $roleName,
            ];

            return $this->apiResponse($data, true, 'Login successful.', 200);

        } catch (\Exception $ex) {
            return $this->apiResponse(null, false, 'Invalid credentials', 401);

        }
    }
        public function loginAdmin(Request $request)
    {
        try {
            $request->validate([
                'email'    => 'required|email',
                'password' => 'required',
            ]);

            $user = User::where('email', $request->email)->first();

            if (! $user || ! Hash::check($request->password, $user->password)) {
                return $this->apiResponse(null, false, 'Invalid credentials', 401);
            }
            $roleName = $user->role ? $user->role->name : 'unknown';
            $data = [
                'name'         => $user->name,
                'access_token' => $user->createToken('auth_token')->plainTextToken,
                'account_type' => $user->account_type,
                'role'      => $roleName,
            ];

            return $this->apiResponse($data, true, 'Login successful.', 200);

        } catch (\Exception $ex) {
            return $this->apiResponse(null, false, 'Invalid credentials', 401);

        }
    }

    public function logout(Request $request)
    {
        try {
            $request->user()->currentAccessToken()->delete();

            return $this->apiResponse(null, true, 'Logged out successfully.', 200);
        } catch (\Exception $ex) {
            return $this->apiResponse(null, false, $ex->getMessage(), 500);
        }
    }


public function sendResetCode(Request $request)
{
    try {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        $code = random_int(10000, 99999);

        
        PasswordResetCode::where('email', $request->email)->delete();

       
        PasswordResetCode::create([
            'email'      => $request->email,
            'code'       => $code,
            'expires_at' => now()->addMinutes(10),
        ]);

        
        Mail::raw("Your password reset code is: {$code}", function ($message) use ($request) {
            $message->to($request->email)->subject('Password Reset Code');
        });

        
        return $this->apiResponse(null, true, 'Reset code sent to your email.', 200);

    } catch (\Illuminate\Validation\ValidationException $ve) {
        
        return $this->apiResponse($ve->errors(), false, 'Validation error.', 422);

    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}



public function resetPasswordWithCode(Request $request)
{
    try {
        $request->validate([
            'email'                     => 'required|email|exists:users,email',
            'code'                      => 'required|string',
            'new_password'              => 'required|min:6|confirmed',
        ]);

        $resetCode = PasswordResetCode::where('email', $request->email)
            ->where('code', $request->code)
            ->first();

        if (! $resetCode) {
            return $this->apiResponse(null, false, 'Invalid code.', 400);
        }

        if (now()->greaterThan($resetCode->expires_at)) {
            return $this->apiResponse(null, false, 'Code expired.', 400);
        }

        
        $user = User::where('email', $request->email)->first();
        $user->password = bcrypt($request->new_password);
        $user->save();
var_dump(bcrypt($request->new_password));
        
        $resetCode->delete();

        return $this->apiResponse(null, true, 'Password reset successfully.', 200);

    } catch (\Illuminate\Validation\ValidationException $ve) {
        return $this->apiResponse($ve->errors(), false, 'Validation error.', 422);

    } catch (\Exception $ex) {
        return $this->apiResponse(null, false, $ex->getMessage(), 500);
    }
}





}


