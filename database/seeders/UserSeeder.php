<?php

namespace Database\Seeders;

use App\Models\User;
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
        $users=collect([
            [
                'name'  => 'Karthik Menon',
                'email' => 'karthik.menon@example.com',
            ],
            [
                'name'  => 'Lakshmi Nair',
                'email' => 'lakshmi.nair@example.com',
            ],
            [
                'name'  => 'Vikram Desai',
                'email' => 'vikram.desai@example.com',
            ],
            [
                'name'  => 'Ananya Gupta',
                'email' => 'ananya.gupta@example.com',
            ],
            [
                'name'  => 'Rohit Malhotra',
                'email' => 'rohit.malhotra@example.com',
            ],
        ]);

        $users->each(function($user)
        {
            User::insert($user);
        });
    }
}
