<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function __invoke()
    {
        $pageTitle = 'My Profile';
        $user = Auth::user();

        return view('profile', compact('pageTitle', 'user'));
    }
}
