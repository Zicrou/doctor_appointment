<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ProduitFormRequest;
use App\Models\Availability;
use App\Models\Produit;
use App\Models\Type;
use Illuminate\Support\Facades\File;
use App\Models\Appointment;
use Illuminate\Validation\ValidationException;
class AppointmentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {   
        return view("admin.appointments.index",
    ["appointments" => Appointment::orderBy('created_at', 'desc')->paginate(25) ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // $disabledDates = ['2026-07-15', '2026-07-18' ,'2026-07-21'];
        $disabledDates2 = Availability::whereIn('date', function ($query) {
                $query->select('date')
                    ->from('appointments')
                    ->groupBy('date')
                    ->havingRaw('COUNT(*) >= 3');})->pluck('date')->toArray();
        return view('admin.appointments.form', [
            'appointment' => new Appointment(),
            'disabledDates' => $disabledDates2,
            // 'types' => Type::pluck('name', 'id'),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request['user_id'] = auth()->id();

        $data = $request->validate([
            'date' => ['required','date','after_or_equal:today'],
            'user_id' => ['required', 'exists:users,id'],
            'time' => ['required', 'date_format:H:i'],
            'address' => ['required', 'string'],
            'meeting_link' => ['nullable', 'string'],
            ]);
        if (\Carbon\Carbon::parse($request['date'] . ' ' . $request['time'])->isPast()) {
               throw ValidationException::withMessages(['time' => 'Veuillez choisir une heure qui n\'est pas dans le passé.'
               ]);
            }

            $availability = Availability::where('date', $data['date'])->count();
            if ($availability >= 3) {
                throw ValidationException::withMessages(['date' => 'Cette date est déjà complète. Veuillez choisir une autre date.'
                ]);
            }

            // $fullDays = Appointment::select('date')
            //     ->where('status', 'accepted')
            //     ->groupBy('date')
            //     ->havingRaw('COUNT(*) >= 3')
            //     ->pluck('date');
            
            
            $availability = Availability::create([
                'date' => $data['date'],
                'active' => $availability + 1 <= 3,
            ]);
            $data['availability_id'] = $availability->id;
            $data['status'] = 'pending';
        $appointment = Appointment::create($data);
        // $appointment->types()->sync($request->validated('types'));
        return to_route('admin.appointments.index')->with('success', 'Le rendez-vous a été créé');
    }

    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Request $request, Appointment $appointment)
    {
        return view('admin.appointments.form', [
            'appointment' => $appointment,
            // 'types' => Type::pluck('name', 'id'),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Appointment $appointment)
    {
        $data = $request->validated();
        $appointment->update($data);
        return to_route('admin.appointments.index')->with('success', 'Le rendez-vous a été mis à jour');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Appointment $appointment)
    {
        $appointment->delete();
        return to_route('admin.appointments.index')->with('success', 'Le rendez-vous a été supprimé');
    }

}
