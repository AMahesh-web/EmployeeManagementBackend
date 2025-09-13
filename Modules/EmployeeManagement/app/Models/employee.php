<?php

namespace Modules\EmployeeManagement\app\Models;

use Illuminate\Database\Eloquent\Model;

class employee extends Model{

    protected $table = 'employee';
    protected $primaryKey = 'id';

    protected $fillable = [
        'empid',
        'name',
        'email',
        'phone',
        'designation',
        'monthly_salary_package',
        'monthly_tax_value', 
        'yearly_increasing_bonus',
        'monthly_net_salary',
        'yearly_net_salary',
       
    ];
}