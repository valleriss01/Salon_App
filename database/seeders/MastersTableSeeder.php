<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Master;
use App\Models\User;

class MastersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::where('email', 'elena@salon.ru')->first();

        Master::create([
            'user_id' => $user->id,
            'bio' => 'Специалист по стрижкам и окрашиванию с 10-летним стажем',
            'photo' => null,
            'experience' => 10,
        ]);

        $master = Master::first();
        $master->services()->attach([1, 2, 5]);
    }
}
