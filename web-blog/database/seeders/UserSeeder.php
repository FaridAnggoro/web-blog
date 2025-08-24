<?php

namespace Database\Seeders;

use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            [
                'fullname' => 'Jhone Due',
                'username' => 'jhonDue',
                'email' => 'jhon@gmail.com',
                'password' => bcrypt('rahasia'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'fullname' => 'Jane Doe',
                'username' => 'janeDoe',
                'email' => 'jane@gmail.com',
                'password' => bcrypt('rahasia'),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];
        foreach ($data as $value) {
            User::insert([
                'fullname' => $value['fullname'],
                'username' => $value['username'],
                'email' => $value['email'],
                'password' => $value['password'],
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
    }
}
