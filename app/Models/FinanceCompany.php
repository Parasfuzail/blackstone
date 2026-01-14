<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinanceCompany extends Model
{
    protected $guarded = [];
    
    public function tenures()
        {
            return $this->hasMany( CompanyTenure::class, 'finance_id' );
        }

}
