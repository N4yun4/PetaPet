<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vaccination extends Model
{
    use HasFactory;

    protected $fillable = [
        'pet_id',
        'nama_vaksin',
        'tanggal_vaksin',
        'vaksin_berikutnya',
        'keterangan',
        'status',
    ];

    protected $casts = [
        'tanggal_vaksin' => 'date',
        'vaksin_berikutnya' => 'date',
    ];

    public function pet()
    {
        return $this->belongsTo(Pet::class, 'pet_id', 'id_pet');
    }
}
