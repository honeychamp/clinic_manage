<?php
namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ReceptionDemoSeeder extends Seeder
{
    public function run()
    {
        // Doctors
        $this->db->table('doctors')->insertBatch([
            ['name' => 'Dr. Ahmed', 'specialization' => 'General Physician', 'phone' => '0312-1111111'],
            ['name' => 'Dr. Sarah', 'specialization' => 'Pediatrics', 'phone' => '0333-2222222'],
            ['name' => 'Dr. Ali',   'specialization' => 'Cardiology', 'phone' => '0345-3333333'],
        ]);
        // Patients
        $this->db->table('patients')->insertBatch([
            ['name' => 'Ali Raza', 'gender' => 'male', 'phone' => '0300-5551111', 'address' => 'Rawalpindi'],
            ['name' => 'Sara Khan', 'gender' => 'female', 'phone' => '0301-5552222', 'address' => 'Islamabad'],
            ['name' => 'Bilal', 'gender' => 'male', 'phone' => '0302-5553333', 'address' => 'Pindi'],
        ]);

        $this->db->table('users')->insert([
            'name'          => 'Receptionist',
            'email'         => 'reception@clinic.local',
            'password_hash' => password_hash('Reception@123', PASSWORD_DEFAULT),
            'phone'         => '0300-0000000',
            'role'          => 'receptionist',
            'status'        => 'active',
            'created_at'    => date('Y-m-d H:i:s'),
        ]);
    }
}
