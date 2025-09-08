<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class AkunSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user=[
            [
                'username' => 'PemilikToko',
                'name' => 'ini adalah PemilikToko',
                'email' => 'pemiliktoko@gmail.com',
                'level' => 'PemilikToko',
                'password' => bcrypt('PemilikToko123!!')
            ],
            [
                'username' => 'Gudang',
                'name' => 'ini adalah gudang',
                'email' => 'gudang@gmail.com',
                'level' => 'Gudang',
                'password' => bcrypt('Gudang123!!')
            ],
            [
                'username' => 'Kasir',
                'name' => 'ini adalah karyawan',
                'email' => 'kasir@gmail.com',
                'level' => 'Kasir',
                'password' => bcrypt('Kasir123!!')
            ]
            ];

            foreach ($user as $key => $value) {
                User::create($value);
            }
    }
}
