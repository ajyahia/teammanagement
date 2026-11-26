<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectMessage extends Model
{
    protected $fillable = ['project_id', 'sender', 'body', 'read_at'];

    public function project()
    {
        return $this->belongsTo(Project::class);
    }
}
