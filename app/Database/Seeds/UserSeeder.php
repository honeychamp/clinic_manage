<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('users')->insertBatch([
            [
                'name'          => 'Super Admin',
                'email'         => 'admin@clinic.local',
                'password_hash' => password_hash('Admin@123', PASSWORD_DEFAULT),
                'role'          => 'superadmin',
                'status'        => 'active',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
            [
                'name'          => 'Receptionist',
                'email'         => 'reception@clinic.local',
                'password_hash' => password_hash('Reception@123', PASSWORD_DEFAULT),
                'role'          => 'receptionist',
                'status'        => 'active',
                'created_at'    => date('Y-m-d H:i:s'),
            ],
        ]);
    }
}
