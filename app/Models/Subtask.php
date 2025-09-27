<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subtask extends Model
{
    protected $fillable = ['task_id','title','description','status'];

    public function task() { return $this->belongsTo(Task::class); }
    public function timelogs() { return $this->morphMany(Timelog::class, 'loggable'); }
}