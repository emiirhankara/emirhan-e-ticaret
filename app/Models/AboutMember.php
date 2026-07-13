<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutMember extends Model
{
    protected $fillable = [
        'name',
        'position',
        'type',
        'department',
        'level',
        'sort_order',
    ];
}
