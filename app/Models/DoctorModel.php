<?php
namespace App\Models;
use CodeIgniter\Model;

class DoctorModel extends Model {
    protected $table='doctors';
    protected $allowedFields=['name','specialization','created_at','updated_at'];
    protected $useTimestamps=true;
    protected $createdField='created_at';
    protected $updatedField='updated_at';
}

