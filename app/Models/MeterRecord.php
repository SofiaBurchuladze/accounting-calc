<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MeterRecord extends Model
{
    public function tenant()
    {
        return $this->belongsTo(Tenant::class);
    }
}
