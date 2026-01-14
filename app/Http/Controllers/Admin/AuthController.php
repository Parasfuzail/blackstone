<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\Admin;
use DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\ForgotPassword;

class AuthController extends Controller
{
    public function login () { 
        return view( 'admin.login' );
    }
    
    public function loginPost ( Request $request ) {
        
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);
 
        if ( auth()->guard( 'admin' )->attempt([ 'email' => $request->input( 'email' ),  'password' => $request->input( 'password' ) ]) ){
            $admin = auth()->guard( 'admin' )->user();
            if ( $admin->exists ){ 
                return redirect( 'admin/dashboard' )->with( 'success','You are Logged in successfully.' );
            }
        } else {
            return back()->with( 'error','Whoops! invalid email and password.' );
        }
    }
    
    public function forgotPassword ( Request $request ) { 
        return view ( 'admin.forgot-password' );
    }
    
    public function sendOtp ( Request $request ) { 
        
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|exists:admins,email',
        ], [
            'email.exists'   => 'This email address is not registered with us.',
            'email.required' => 'Please enter email address.',
            'email.email'    => 'Please enter a valid email address.',
        ]);
        
        if ( $validator->fails() ) {
            return back()->withErrors($validator)->withInput();
        }
        
        $user = Admin::where( 'email', $request->email )->first();
        $otp  = rand(1000, 9999);
       
        // Store the email in the session
        session([ 'email' => $user->email ]);
        
        // Use updateOrInsert to avoid duplicate entry error
        DB::table('password_reset_tokens')->updateOrInsert(
            [ 'email' => $user->email ], 
            [
              'token'      => $otp,          
              'created_at' => now(),    
            ]
        );
        
        Mail::to( $user->email )->send(new ForgotPassword([
            'email'      => $user->email,
            'token'      => $otp,
            'subject'    => 'OTP for Password Reset',
            'title'      => 'OTP Verification Request',
            'first_name' => $user->first_name,
        ]));
       
        return redirect()->route( 'verify.otp' )->with( 'success', 'OTP sent successfully to your email.' );
    }
    
    public function verifyOtp () {
       return view( 'admin.otp-password' ); 
    }
    
    public function otpVerification ( Request $request ) { 
        $validator = Validator::make($request->all(), [
            'otp' => 'required|array|size:4',
        ]);
        
        if ( $validator->fails() ) {
            return back()->withErrors($validator)->withInput();
        }
        
        $otpString = implode( '', $request->otp ); 
    
        // Validate the OTP format (check that it's exactly 4 digits)
        if (!preg_match('/^\d{4}$/', $otpString)) {
            return back()->with( 'error', 'Please enter your otp' );
        }
    
        $email = session('email'); 
        
        // Retrieve the OTP record from the database
        $otpRecord = DB::table( 'password_reset_tokens' )->where( 'email', $email )->first();
    
        // Check if the OTP exists and matches
        if ( $otpRecord && $otpRecord->token == $otpString ) {
            // OTP is valid, proceed to reset password
            return redirect()->route( 'reset.password' )->with( 'success', 'OTP verified successfully.' );
        } else {
            return back()->with( 'error', 'Invalid OTP. Please try again.' );
        }
    }
    
    public function resetPassword () {
       return view( 'admin.reset-password' ); 
    }
    
    public function updatePassword ( Request $request ) { 
       
        $validator = Validator::make($request->all(), [
            'password'              => 'required|min:8',
            'password_confirmation' => 'required|same:password',
        ], [
            'password.required'              => 'Please enter a new password.',
            'password.min'                   => 'Password must be at least 8 characters.',
            'password_confirmation.required' => 'Please confirm your password.',
            'password_confirmation.same'     => 'The confirm password does not match.',
        ]);
        
        if ( $validator->fails() ) {
            return back()->withErrors($validator)->withInput();
        }
        
        $email = session( 'email' );
        
        $admin = Admin::where( 'email', $email )->first();
        
        if ( $admin ) {
            $admin->password = bcrypt( $request->password );
            $admin->save();
    
            // Clear the email session (to prevent the user from reusing the same OTP)
            session()->forget( 'email' );
            
            return redirect()->route( 'login.index' )->with( 'success', 'Your password has been reset successfully.' );
        }
        
        return back()->withErrors([ 'error' => 'User not found. Please try again.' ]);
    }
    
    public function logout ( Request $request ) { 
        auth()->guard( 'admin' )->logout();
    
        // Optional: invalidate session and regenerate token
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    
        return redirect()->route( 'login.index' )->with( 'success', 'You have been logged out.' );
    }
    
}
