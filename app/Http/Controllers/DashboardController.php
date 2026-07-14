<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\User;
use App\Models\Availability;

class DashboardController extends Controller
{
    public function index()
    {
        $appointments = Appointment::where('user_id', auth()->id())->get();
        return view('dashboard', [
            'users' => User::count(),
            'appointments' => $appointments,
        ]);
    }
}
