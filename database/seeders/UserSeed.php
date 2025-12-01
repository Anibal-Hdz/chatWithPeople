<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeed extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        
        User::create([
            'name' => 'Israel Galvan',
            'email' => 'Igalvan@utt.edu.mx',
            'password' => bcrypt('password'),
        ]);

        User::create([
            'name' => 'Anibal Hernandez',
            'email' => 'anibalhernandez787@gmail.com',
            'password' => bcrypt('031022031022'),
        ]);

        User::create([
            'name' => 'Carlos Garcia',
            'email' => 'carlosgarcia@gmail.com',
            'password' => bcrypt('carlos123')
        ]);

         User::create([
            'name' => 'Sara Saldivar',
            'email' => 'sarasaldivar@gmail.com',
            'password' => bcrypt('86362258'),
        ]);

         User::create([
            'name' => 'Noe Azael',
            'email' => 'noeazael@gmail.com',
            'password' => bcrypt('azael1234'),
        ]);

        User::create([
            'name' => 'Ema',
            'email' => 'ema123@gmail.com',
            'password' => bcrypt('ema12345'),
        ]);

        User::create([
            'name' => 'Luis Fernando',
            'email' => 'luis123@gmail.cpm',
            'password' => bcrypt('luis12345'),]);

    }

}
