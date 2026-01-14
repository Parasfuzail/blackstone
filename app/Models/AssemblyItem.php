<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AssemblyItem extends Model
{
    public function assembly()
    {
        return $this->belongsTo(Assembly::class);
    }
}
