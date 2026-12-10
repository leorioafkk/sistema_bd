<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class DemoDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = collect([
            ['name' => 'Novela', 'description' => 'Novelas y narrativa.'],
            ['name' => 'Ciencia', 'description' => 'Ciencia y divulgación.'],
            ['name' => 'Historia', 'description' => 'Historia y biografías.'],
            ['name' => 'Fantasía', 'description' => 'Fantasía y ciencia ficción.'],
            ['name' => 'Infantil', 'description' => 'Lecturas para niños y jóvenes.'],
        ])->map(fn (array $attributes): Category => Category::query()->firstOrCreate(
            ['name' => $attributes['name']],
            $attributes + ['status' => 'active'],
        ));

        $adminRole = Role::query()->where('name', 'admin')->firstOrFail();
        $librarianRole = Role::query()->where('name', 'librarian')->firstOrFail();
        $memberRole = Role::query()->where('name', 'member')->firstOrFail();

        $admin = User::query()->firstOrCreate(
            ['email' => 'admin@biblioteca.test'],
            [
                'name' => 'Administrador Demo',
                'password' => 'BibliotecaDemo2026!',
                'role_id' => $adminRole->getKey(),
                'status' => 'active',
            ],
        );

        $librarian = User::query()->firstOrCreate(
            ['email' => 'bibliotecario@biblioteca.test'],
            [
                'name' => 'Bibliotecario Demo',
                'password' => 'BibliotecaDemo2026!',
                'role_id' => $librarianRole->getKey(),
                'status' => 'active',
            ],
        );

        User::query()->firstOrCreate(
            ['email' => 'lector@biblioteca.test'],
            [
                'name' => 'Lector Demo',
                'password' => 'BibliotecaDemo2026!',
                'role_id' => $memberRole->getKey(),
                'status' => 'active',
            ],
        );

    }
}
