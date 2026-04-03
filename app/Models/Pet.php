<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pet extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_pet';

    protected $fillable = [
        'id_user',
        'nama_hewan',
        'jenis',
        'umur',
        'tanggal_lahir',
        'jenis_kelamin',
        'warna',
        'berat',
        'foto',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'berat' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function healthRecords()
    {
        return $this->hasMany(HealthRecord::class, 'id_pet', 'id_pet');
    }

    public function vaccinations()
    {
        return $this->hasMany(Vaccination::class, 'pet_id', 'id_pet');
    }
}
