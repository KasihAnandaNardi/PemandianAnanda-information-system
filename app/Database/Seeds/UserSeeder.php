<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;
use App\Models\UserModel;

class UserSeeder extends Seeder
{
    public function run()
    {
        $userModel = new UserModel();

        $userModel->insert([
            'name'     => 'Administrator',
            'username' => 'admin@gmail.com',
            'password' => '123456', // plain text
            'role'     => 'admin',
            'created_at' => date('Y-m-d H:i:s'),
        ]);
    }
}
