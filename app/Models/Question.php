<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    protected $fillable = ['text', 'type','questionnaire_id', 'required'];
    public function options() {
        return $this->hasMany(Option::class);
    }
}
