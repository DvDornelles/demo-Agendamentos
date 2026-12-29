<?php

namespace App\Http\Controllers;

use App\Models\Appointment;

class ViewsController extends Controller
{
    public function home(){
        $appointments = Appointment::with(['client', 'barber'])
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at', 'asc')
            ->get();


        return view('home', compact('appointments'));
    }
}