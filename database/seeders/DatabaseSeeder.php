<?php

namespace Database\Seeders;

use App\Models\HealthRecord;
use App\Models\Pet;
use App\Models\User;
use App\Models\Vaccination;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        $admin = User::create([
            'name'     => 'Admin PetaPet',
            'email'    => 'admin@petapet.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Owner user
        $owner = User::create([
            'name'     => 'Priti Shinta',
            'email'    => 'priti@petapet.com',
            'password' => Hash::make('password'),
            'role'     => 'owner',
        ]);

        // Pet 1 - Kucing
        $milo = Pet::create([
            'id_user'       => $owner->id,
            'nama_hewan'    => 'Milo',
            'jenis'         => 'Kucing',
            'umur'          => 24,
            'tanggal_lahir' => '2022-03-15',
            'jenis_kelamin' => 'Jantan',
            'warna'         => 'Oranye Putih',
            'berat'         => 4.50,
        ]);

        // Pet 2 - Anjing
        $luna = Pet::create([
            'id_user'       => $owner->id,
            'nama_hewan'    => 'Luna',
            'jenis'         => 'Anjing',
            'umur'          => 18,
            'tanggal_lahir' => '2022-09-01',
            'jenis_kelamin' => 'Betina',
            'warna'         => 'Coklat',
            'berat'         => 8.20,
        ]);

        // Health records for Milo
        HealthRecord::create([
            'id_pet'              => $milo->id_pet,
            'tanggal_pemeriksaan' => '2024-01-10',
            'keluhan'             => 'Nafsu makan menurun, terlihat lemas',
            'diagnosis'           => 'Infeksi saluran pencernaan ringan',
            'tindakan_medis'      => 'Pemeriksaan fisik, pemberian obat',
            'obat'                => 'Metronidazole 250mg, Vitamin B12',
            'catatan_dokter'      => 'Berikan makanan lunak selama 3 hari, pantau kondisi',
            'status_kesehatan'    => 'Sakit',
        ]);

        HealthRecord::create([
            'id_pet'              => $milo->id_pet,
            'tanggal_pemeriksaan' => '2024-03-20',
            'keluhan'             => 'Pemeriksaan rutin, kondisi normal',
            'diagnosis'           => 'Sehat',
            'tindakan_medis'      => 'Pemeriksaan fisik, penimbangan berat badan',
            'obat'                => null,
            'catatan_dokter'      => 'Kondisi sangat baik, berat badan ideal',
            'status_kesehatan'    => 'Sehat',
        ]);

        // Health records for Luna
        HealthRecord::create([
            'id_pet'              => $luna->id_pet,
            'tanggal_pemeriksaan' => '2024-02-14',
            'keluhan'             => 'Gatal-gatal pada kulit, menggaruk terus-menerus',
            'diagnosis'           => 'Dermatitis alergi',
            'tindakan_medis'      => 'Pembersihan luka, pemberian antihistamin',
            'obat'                => 'Chlorpheniramine 4mg, Salep Hydrocortisone',
            'catatan_dokter'      => 'Hindari makanan yang mengandung ayam, kontrol ulang 2 minggu',
            'status_kesehatan'    => 'Dalam Perawatan',
        ]);

        // Vaccinations for Milo
        Vaccination::create([
            'pet_id'            => $milo->id_pet,
            'nama_vaksin'       => 'Rabies',
            'tanggal_vaksin'    => '2023-03-15',
            'vaksin_berikutnya' => '2024-03-15',
            'keterangan'        => 'Vaksin tahunan',
            'status'            => 'Sudah',
        ]);

        Vaccination::create([
            'pet_id'            => $milo->id_pet,
            'nama_vaksin'       => 'FCV (Feline Calicivirus)',
            'tanggal_vaksin'    => '2024-03-20',
            'vaksin_berikutnya' => '2025-03-20',
            'keterangan'        => 'Vaksin combo kucing',
            'status'            => 'Terjadwal',
        ]);

        // Vaccinations for Luna
        Vaccination::create([
            'pet_id'            => $luna->id_pet,
            'nama_vaksin'       => 'Distemper',
            'tanggal_vaksin'    => '2023-09-01',
            'vaksin_berikutnya' => '2024-09-01',
            'keterangan'        => 'Vaksin combo anjing (DHPP)',
            'status'            => 'Terjadwal',
        ]);

        Vaccination::create([
            'pet_id'            => $luna->id_pet,
            'nama_vaksin'       => 'Rabies',
            'tanggal_vaksin'    => '2023-09-01',
            'vaksin_berikutnya' => '2024-09-01',
            'keterangan'        => 'Wajib tahunan',
            'status'            => 'Terjadwal',
        ]);
    }
}
