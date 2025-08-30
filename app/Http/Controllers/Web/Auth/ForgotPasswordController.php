<?php

namespace App\Http\Controllers\Web\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ForgotPasswordController extends Controller
{
    public function showForgotPasswordForm(){
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request){
        
    }
}