<?php
namespace App\Http\Controllers\Manager;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{

    //preview manager dashboard.
    
    public function index()
    {
        return view('manager.dashboard');
    }
}
