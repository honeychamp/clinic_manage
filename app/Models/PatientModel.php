<?php
namespace App\Models;

use CodeIgniter\Model;

class PatientModel extends Model
{
    protected $table = 'patients';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'name', 'dob', 'gender', 'phone', 'address',
        'created_at', 'updated_at'
    ];

    public $useTimestamps = true; // IMPORTANT
}
