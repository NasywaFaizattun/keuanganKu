<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Report extends Model
{
    //
    use SoftDeletes;

    protected $fillable = ['user_id', 'total_income', 'total_expense', 'balance', 'report_date'];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
