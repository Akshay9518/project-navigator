<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Timelog extends Model
{
    protected $fillable = ['loggable_id','loggable_type','user_id','work_date','hours','description'];

    public function loggable() { return $this->morphTo(); }
    public function user() { return $this->belongsTo(User::class); }
}