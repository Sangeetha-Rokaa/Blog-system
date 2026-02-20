<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
class AdminSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin',
            'email' => 'Sangeetharoka41@gmail.com',
            'password' => Hash::make('123456'),
            'is_admin' => true,
        ]);
    }
}
