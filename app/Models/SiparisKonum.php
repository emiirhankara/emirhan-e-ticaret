<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiparisKonum extends Model
{
    protected $table = 'siparis_konum';

    protected $fillable = [
        'user_id',
        'il',
        'ilce',
        'adres',
        'kapi_no',
        'telefon',
        'is_default',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
