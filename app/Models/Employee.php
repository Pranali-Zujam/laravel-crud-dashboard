<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $table = 'employees';
    protected $primaryKey = 'id';

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'joining_date',
        'department_id',
        'salary',
        'created_at'
    ];


    public function department()
    {
        return $this->hasOne(Department::class, 'department_id', 'department_id');
    }
}
