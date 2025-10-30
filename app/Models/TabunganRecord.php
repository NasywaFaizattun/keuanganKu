<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TabunganRecord extends Model
{
    protected $fillable = ['tabungan_id', 'jumlah'];

    public function tabungan()
    {
        return $this->belongsTo(Tabungan::class, 'tabungan_id');
    }
}
