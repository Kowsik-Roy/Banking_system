<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmailVerificationController extends Controller
{
    public function showForm(){
        if (Auth::user()->is_verified){
            return redirect('/dashboard');
        }
        return view('auth.verify-email');
    }
    public function verifyCode(Request $request){
        $request->validate(['code'=> ['required','regex:/^[0-9]{5,6}$/'],]);
        $user = Auth::user()->fresh();
        $code = (string) $request->code;
        $demoCode = (string) env('DEMO_VERIFICATION_CODE', '99999');

        if ($code === $demoCode || (string) $user->verification_code === $code){
        $user->update(['is_verified' => true, 'verification_code' => null,]);
        Auth::setUser($user->fresh());

        return redirect('/dashboard')->with('success', 'Email Verified Sucessfully!');

        }else{
        return back()->with('error','Invalid verification code.');

        }
    }
}
