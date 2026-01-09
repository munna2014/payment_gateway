<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Student::create([
            'name' => 'Vraj Chauhan',
            'email' => 'vrajchauhan@gmail.com',
            'phone' => '9876543210',
            'date_of_birth' => '2003-11-01',
            'address' => 'Borivali East, Mumbai, Maharashtra, India'
        ]);

        Student::create([
            'name' => 'John Smith',
            'email' => 'john.smith@gmail.com',
            'phone' => '9876543211',
            'date_of_birth' => '2002-05-15',
            'address' => 'Downtown, New York, USA'
        ]);

        Student::create([
            'name' => 'Sarah Johnson',
            'email' => 'sarah.johnson@gmail.com',
            'phone' => '9876543212',
            'date_of_birth' => '2003-08-22',
            'address' => 'Central London, UK'
        ]);
    }
}
