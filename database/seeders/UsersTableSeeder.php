<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Администратор',
            'email' => 'admin@salon.ru',
            'password' => Hash::make('password'),
            'phone' => '+7 (999) 111-22-33',
            'role_id' => 3,
        ]);

        $master = User::create([
            'name' => 'Елена',
            'email' => 'elena@salon.ru',
            'password' => Hash::make('password'),
            'phone' => '+7 (999) 123-45-67',
            'role_id' => 2,
        ]);

        User::create([
            'name' => 'Анна',
            'email' => 'anna@mail.ru',
            'password' => Hash::make('password'),
            'phone' => '+7 (999) 987-65-43',
            'role_id' => 1,
        ]);
    }
}
