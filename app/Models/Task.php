<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    protected $fillable = [
        'creator_id','assignee_id','title','description','due_date','priority','status'
    ];

    public function creator() { return $this->belongsTo(User::class, 'creator_id'); }
    public function assignee() { return $this->belongsTo(User::class, 'assignee_id'); }

    public function subtasks(): HasMany { return $this->hasMany(Subtask::class); }
    public function checklists(): HasMany { return $this->hasMany(Checklist::class); }
    public function timelogs() { return $this->morphMany(Timelog::class, 'loggable'); }
    public function logs(): HasMany { return $this->hasMany(TaskLog::class); }
}
