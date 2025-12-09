<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoggedController extends Controller
{
    public function logged()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        return view('logged');
    }
}

