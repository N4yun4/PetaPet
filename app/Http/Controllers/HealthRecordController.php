<?php

namespace App\Http\Controllers;

use App\Models\HealthRecord;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HealthRecordController extends Controller
{
    private function getPetAndAuthorize($petId): Pet
    {
        $pet  = Pet::findOrFail($petId);
        $user = Auth::user();
        if (!$user->isAdmin() && $pet->id_user !== $user->id) {
            abort(403);
        }
        return $pet;
    }

    public function index($petId)
    {
        $pet     = $this->getPetAndAuthorize($petId);
        $records = HealthRecord::where('id_pet', $petId)
            ->orderBy('tanggal_pemeriksaan', 'desc')
            ->paginate(10);
        return view('health_records.index', compact('pet', 'records'));
    }

    public function create($petId)
    {
        $pet = $this->getPetAndAuthorize($petId);
        return view('health_records.create', compact('pet'));
    }

    public function store(Request $request, $petId)
    {
        $pet = $this->getPetAndAuthorize($petId);

        $request->validate([
            'tanggal_pemeriksaan' => 'required|date',
            'keluhan'             => 'required|string',
            'diagnosis'           => 'nullable|string',
            'tindakan_medis'      => 'nullable|string',
            'obat'                => 'nullable|string|max:255',
            'catatan_dokter'      => 'nullable|string',
            'status_kesehatan'    => 'required|in:Sehat,Sakit,Dalam Perawatan',
        ]);

        HealthRecord::create([
            'id_pet'              => $pet->id_pet,
            'tanggal_pemeriksaan' => $request->tanggal_pemeriksaan,
            'keluhan'             => $request->keluhan,
            'diagnosis'           => $request->diagnosis,
            'tindakan_medis'      => $request->tindakan_medis,
            'obat'                => $request->obat,
            'catatan_dokter'      => $request->catatan_dokter,
            'status_kesehatan'    => $request->status_kesehatan,
        ]);

        return redirect()->route('health-records.index', $petId)
            ->with('success', 'Catatan kesehatan berhasil ditambahkan!');
    }

    public function edit($petId, $id)
    {
        $pet    = $this->getPetAndAuthorize($petId);
        $record = HealthRecord::where('id_pet', $petId)->findOrFail($id);
        return view('health_records.edit', compact('pet', 'record'));
    }

    public function update(Request $request, $petId, $id)
    {
        $pet    = $this->getPetAndAuthorize($petId);
        $record = HealthRecord::where('id_pet', $petId)->findOrFail($id);

        $request->validate([
            'tanggal_pemeriksaan' => 'required|date',
            'keluhan'             => 'required|string',
            'diagnosis'           => 'nullable|string',
            'tindakan_medis'      => 'nullable|string',
            'obat'                => 'nullable|string|max:255',
            'catatan_dokter'      => 'nullable|string',
            'status_kesehatan'    => 'required|in:Sehat,Sakit,Dalam Perawatan',
        ]);

        $record->update($request->except(['_token', '_method']));

        return redirect()->route('health-records.index', $petId)
            ->with('success', 'Catatan kesehatan berhasil diperbarui!');
    }

    public function destroy($petId, $id)
    {
        $pet    = $this->getPetAndAuthorize($petId);
        $record = HealthRecord::where('id_pet', $petId)->findOrFail($id);
        $record->delete();

        return redirect()->route('health-records.index', $petId)
            ->with('success', 'Catatan kesehatan berhasil dihapus!');
    }
}
