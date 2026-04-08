<?php

namespace App\Models;

use CodeIgniter\Model;

class EmployeeModel extends Model
{
    protected $table = 'employee';
    protected $primaryKey = 'employee_id';

    protected $allowedFields = [
        'user_name',
        'first_name',
        'last_name',
        'age',
        'email_id',
        'desigination',
        'contact_no',
        'city'
    ];
}