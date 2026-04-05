<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BajaNino extends Model
{
    protected $table = 'baja_ninios';
    protected $primaryKey = 'id_baja';
    public $timestamps = false;

    protected $fillable = [
        'id_baja',
        'id_ninio',
        'motivo',
        'fecha'
    ];
}