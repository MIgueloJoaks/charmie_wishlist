<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     * Solo asegura la existencia de los perfiles de Yahilin y Miguel.
     * No inserta productos de prueba para mantener la lista 100% limpia y personalizada.
     */
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'yahilin@charmie.app'],
            [
                'name' => 'Yahilin',
                'password' => Hash::make('yahi123'),
            ]
        );

        User::firstOrCreate(
            ['email' => 'miguel@charmie.app'],
            [
                'name' => 'Miguel',
                'password' => Hash::make('migue123'),
            ]
        );
    }
}
