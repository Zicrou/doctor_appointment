<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use App\Models\Availability;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        if(Auth::user()->role == 'user'){
            $appointments = Appointment::where('user_id', auth()->id())->get();
        }else{
            $appointments = Appointment::all();
        }
        return view('dashboard', [
            // 'users' => User::count(),
            'appointments' => $appointments,
        ]);
    }
}
