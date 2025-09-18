<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MainController extends Controller
{
    //
    public function nova_pagina(){
        return view("nova_pagina");
    }

    public function nova_pagina_2(){
        return view('nova_pagina_2');
    }

    public function logout(){
        Auth::logout();

        session()->invalidate();
        session()->regenerateToken();

        return redirect('/');
    }
}
