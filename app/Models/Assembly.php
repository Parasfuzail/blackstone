<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Assembly extends Model
{
    protected $guarded = [];
    
     // One item can belong to many assemblies
    public function assemblies()
    {
        return $this->belongsToMany(Assembly::class, 'assembly_items');
    }
    
    public function items()
    {
        return $this->belongsToMany(Item::class, 'assembly_items');
    }
}
