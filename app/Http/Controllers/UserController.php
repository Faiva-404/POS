<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function profile($id, $name)
    {
        if ($name === 'Sory') {
            $name = 'Faiva';
        }

        return view('user.profile', compact('id', 'name'));
    }
}
