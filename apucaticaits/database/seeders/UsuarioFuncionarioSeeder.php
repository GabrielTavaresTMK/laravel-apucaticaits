<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UsuarioFuncionarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run(): void
{
    User::create([
        'name' => 'Funcionario',
        'email' => 'funcionario@gmail.com',
        'password' => Hash::make('senha123'),
        'papel' => 'funcionario',
    ]);
}
}
