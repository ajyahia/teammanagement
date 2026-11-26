<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartnerMessage extends Model
{
    protected $fillable = ['partner_project_id', 'sender', 'body', 'read_at'];

    public function project()
    {
        return $this->belongsTo(PartnerProject::class, 'partner_project_id');
    }
}
