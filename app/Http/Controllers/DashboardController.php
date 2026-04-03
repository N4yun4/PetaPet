<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\HealthRecord;
use App\Models\Vaccination;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isAdmin()) {
            $totalPets         = Pet::count();
            $totalHealthRecords = HealthRecord::count();
            $upcomingVaccinations = Vaccination::where('vaksin_berikutnya', '>=', now()->toDateString())
                ->where('status', '!=', 'Sudah')
                ->with('pet')
                ->orderBy('vaksin_berikutnya')
                ->take(5)
                ->get();
            $totalUsers = \App\Models\User::count();
        } else {
            $petIds = $user->pets()->pluck('id_pet');
            $totalPets = $petIds->count();
            $totalHealthRecords = HealthRecord::whereIn('id_pet', $petIds)->count();
            $upcomingVaccinations = Vaccination::whereIn('pet_id', $petIds)
                ->where('vaksin_berikutnya', '>=', now()->toDateString())
                ->where('status', '!=', 'Sudah')
                ->with('pet')
                ->orderBy('vaksin_berikutnya')
                ->take(5)
                ->get();
            $totalUsers = null;
        }

        return view('dashboard.index', compact(
            'totalPets',
            'totalHealthRecords',
            'upcomingVaccinations',
            'totalUsers'
        ));
    }
}
