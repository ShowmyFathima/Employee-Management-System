<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Designation;

class Department extends Model
{
    protected $fillable = [
        'name',
        'code',
        'description',
        'status',
        'created_by'
    ];

    public function designations():hasMany
    {
        return $this->hasMany(Designation::class,'department_id');
    }
}
