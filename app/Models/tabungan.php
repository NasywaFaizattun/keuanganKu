<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Tabungan extends Model
{

    use SoftDeletes;

    protected $primaryKey = 'id_tabungan';

    protected $fillable = [
        'user_id',
        'nama_tabungan',
        'jumlah_target',
        'jangka_waktu',
        'saldo',
        'status'
    ];

    public function records()
    {
        return $this->hasMany(TabunganRecord::class, 'tabungan_id', 'id_tabungan');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function getPerBulanAttribute()
    {
        return ceil($this->jumlah_target / $this->jangka_waktu);
    }

    public function getSisaAttribute()
    {
        return max($this->jumlah_target - $this->saldo, 0);
    }
}
