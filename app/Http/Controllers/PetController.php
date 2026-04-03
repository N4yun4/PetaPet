<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PetController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        if ($user->isAdmin()) {
            $pets = Pet::with('user')->latest()->paginate(10);
        } else {
            $pets = Pet::where('id_user', $user->id)->latest()->paginate(10);
        }
        return view('pets.index', compact('pets'));
    }

    public function create()
    {
        return view('pets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_hewan'    => 'required|string|max:255',
            'jenis'         => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Jantan,Betina',
            'umur'          => 'nullable|integer|min:0',
            'tanggal_lahir' => 'nullable|date',
            'warna'         => 'nullable|string|max:100',
            'berat'         => 'nullable|numeric|min:0',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except('foto');
        $data['id_user'] = Auth::id();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('pets', 'public');
        }

        Pet::create($data);

        return redirect()->route('pets.index')
            ->with('success', 'Hewan peliharaan berhasil ditambahkan!');
    }

    public function show($id)
    {
        $pet = Pet::with(['healthRecords' => function ($q) {
            $q->orderBy('tanggal_pemeriksaan', 'desc');
        }, 'vaccinations' => function ($q) {
            $q->orderBy('tanggal_vaksin', 'desc');
        }])->findOrFail($id);

        $this->authorizeOwnership($pet);

        return view('pets.show', compact('pet'));
    }

    public function edit($id)
    {
        $pet = Pet::findOrFail($id);
        $this->authorizeOwnership($pet);
        return view('pets.edit', compact('pet'));
    }

    public function update(Request $request, $id)
    {
        $pet = Pet::findOrFail($id);
        $this->authorizeOwnership($pet);

        $request->validate([
            'nama_hewan'    => 'required|string|max:255',
            'jenis'         => 'required|string|max:100',
            'jenis_kelamin' => 'required|in:Jantan,Betina',
            'umur'          => 'nullable|integer|min:0',
            'tanggal_lahir' => 'nullable|date',
            'warna'         => 'nullable|string|max:100',
            'berat'         => 'nullable|numeric|min:0',
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->except(['foto', '_token', '_method']);

        if ($request->hasFile('foto')) {
            if ($pet->foto) {
                Storage::disk('public')->delete($pet->foto);
            }
            $data['foto'] = $request->file('foto')->store('pets', 'public');
        }

        $pet->update($data);

        return redirect()->route('pets.show', $pet->id_pet)
            ->with('success', 'Data hewan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $pet = Pet::findOrFail($id);
        $this->authorizeOwnership($pet);

        if ($pet->foto) {
            Storage::disk('public')->delete($pet->foto);
        }

        $pet->delete();

        return redirect()->route('pets.index')
            ->with('success', 'Hewan peliharaan berhasil dihapus!');
    }

    private function authorizeOwnership(Pet $pet): void
    {
        $user = Auth::user();
        if (!$user->isAdmin() && $pet->id_user !== $user->id) {
            abort(403, 'Anda tidak memiliki akses ke data ini.');
        }
    }
}
