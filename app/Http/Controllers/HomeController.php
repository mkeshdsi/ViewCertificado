<?php

namespace App\Http\Controllers;

use App\Models\Logger;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\User;

class HomeController extends Controller
{
    private $Logger;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        return view('home');
        // Registro de logs de acesso ao sistema
        $this->Logger = new Logger();
        $this->Logger->log('info', '[id=' . Auth::user()->id . ', nome=' . Auth::user()->name . ', email=' . Auth::user()->email . ']' . ' Fez o login');
    }
}
