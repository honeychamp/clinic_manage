<?php
namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = 'users';
    protected $allowedFields = [
        'name','email','password_hash','phone','role','status','created_at','updated_at'
    ];
    protected $useTimestamps = true;

    protected $validationRules = [
        'name'  => 'required|min_length[3]',
        'email' => 'required|valid_email',
        'role'  => 'required|in_list[superadmin,receptionist,doctor,pharmacist,patient]'
    ];
}
