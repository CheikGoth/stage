<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Enum\UserRole;
class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       User::create([
        "name"=>"Admin",
        "email"=>"student@supnum.mr",
        "password"=>Hash::make("1234"),
        "role"=>UserRole::Student
    ]
       );
    }
}
