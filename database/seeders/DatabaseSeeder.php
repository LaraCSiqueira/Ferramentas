<?php

namespace Database\Seeders;

use App\Models\Produto;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        //USUÁRIO

    User::create([
        'name' => 'Admin',
        'email' => 'admin@senai.br',
        'password' => Hash::make('123'),
    ]);

    //PRODUTO
    Produto::create([
        'nome' => 'Martelo',
        'valor' => 50.90,
        'qntd_estoque' => 0,
        'qntd_minima' => 5
    ]);

    Produto::create([
        'nome' => 'Alicate',
        'valor' => 30,
        'qntd_estoque' => 0,
        'qntd_minima' => 3
    ]);

    Produto::create([
        'nome' => 'Furadeira',
        'valor' => 99.99,
        'qntd_estoque' => 0,
        'qntd_minima' => 8
    ]);

    }
}
