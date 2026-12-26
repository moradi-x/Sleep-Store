<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use App\Models\User;

class AccountController extends Controller
{
    public function dashboard()
    {
        /** @var User $user */
        $user = auth()->user();

        $user->load('address');

        return view('home.account.dashboard', compact('user'));
    }
}