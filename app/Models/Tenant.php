<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tenant extends Model
{
    public function meterRecords()
    {
        return $this->hasMany(MeterRecord::class);
    }
}
