<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class HealthRecord extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_healthrecord';

    protected $fillable = [
        'id_pet',
        'tanggal_pemeriksaan',
        'keluhan',
        'diagnosis',
        'tindakan_medis',
        'obat',
        'catatan_dokter',
        'status_kesehatan',
    ];

    protected $casts = [
        'tanggal_pemeriksaan' => 'date',
    ];

    public function pet()
    {
        return $this->belongsTo(Pet::class, 'id_pet', 'id_pet');
    }
}
