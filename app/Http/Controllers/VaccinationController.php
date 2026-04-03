<?php

namespace App\Http\Controllers;

use App\Models\Vaccination;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VaccinationController extends Controller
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
        $pet          = $this->getPetAndAuthorize($petId);
        $vaccinations = Vaccination::where('pet_id', $petId)
            ->orderBy('tanggal_vaksin', 'desc')
            ->paginate(10);
        return view('vaccinations.index', compact('pet', 'vaccinations'));
    }

    public function create($petId)
    {
        $pet = $this->getPetAndAuthorize($petId);
        return view('vaccinations.create', compact('pet'));
    }

    public function store(Request $request, $petId)
    {
        $pet = $this->getPetAndAuthorize($petId);

        $request->validate([
            'nama_vaksin'       => 'required|string|max:255',
            'tanggal_vaksin'    => 'required|date',
            'vaksin_berikutnya' => 'nullable|date|after:tanggal_vaksin',
            'keterangan'        => 'nullable|string',
            'status'            => 'required|in:Sudah,Belum,Terjadwal',
        ]);

        Vaccination::create([
            'pet_id'            => $pet->id_pet,
            'nama_vaksin'       => $request->nama_vaksin,
            'tanggal_vaksin'    => $request->tanggal_vaksin,
            'vaksin_berikutnya' => $request->vaksin_berikutnya,
            'keterangan'        => $request->keterangan,
            'status'            => $request->status,
        ]);

        return redirect()->route('vaccinations.index', $petId)
            ->with('success', 'Data vaksinasi berhasil ditambahkan!');
    }

    public function edit($petId, $id)
    {
        $pet         = $this->getPetAndAuthorize($petId);
        $vaccination = Vaccination::where('pet_id', $petId)->findOrFail($id);
        return view('vaccinations.edit', compact('pet', 'vaccination'));
    }

    public function update(Request $request, $petId, $id)
    {
        $pet         = $this->getPetAndAuthorize($petId);
        $vaccination = Vaccination::where('pet_id', $petId)->findOrFail($id);

        $request->validate([
            'nama_vaksin'       => 'required|string|max:255',
            'tanggal_vaksin'    => 'required|date',
            'vaksin_berikutnya' => 'nullable|date|after:tanggal_vaksin',
            'keterangan'        => 'nullable|string',
            'status'            => 'required|in:Sudah,Belum,Terjadwal',
        ]);

        $vaccination->update($request->except(['_token', '_method']));

        return redirect()->route('vaccinations.index', $petId)
            ->with('success', 'Data vaksinasi berhasil diperbarui!');
    }

    public function destroy($petId, $id)
    {
        $pet         = $this->getPetAndAuthorize($petId);
        $vaccination = Vaccination::where('pet_id', $petId)->findOrFail($id);
        $vaccination->delete();

        return redirect()->route('vaccinations.index', $petId)
            ->with('success', 'Data vaksinasi berhasil dihapus!');
    }
}
