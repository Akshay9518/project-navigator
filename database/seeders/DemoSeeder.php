<?php

namespace Database\Seeders;

use App\Models\Task;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $u1 = User::firstOrCreate(['email' => 'akshay12@gmil.com'], [
            'name' => 'Akshay',
            'password' => Hash::make('password')
        ]);
        $u2 = User::firstOrCreate(['email' => 'akshay11@gmail.com'], [
            'name' => 'Ak',
            'password' => Hash::make('password')
        ]);

        Task::firstOrCreate([
            'title' => 'Initial Demo Task',
            'creator_id' => $u1->id,
            'assignee_id' => $u2->id,
        ], [
            'description' => 'Walk through the Project Navigator demo.',
            'priority' => 'high',
            'status' => 'in_progress',
        ]);
    }
}
