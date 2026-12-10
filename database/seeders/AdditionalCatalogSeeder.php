<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Database\Seeder;

class AdditionalCatalogSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categoryDescriptions = [
            'Novela' => 'Novelas y narrativa.',
            'Ciencia' => 'Ciencia y divulgación.',
            'Historia' => 'Historia y biografías.',
            'Fantasía' => 'Fantasía y ciencia ficción.',
            'Infantil' => 'Lecturas para niños y jóvenes.',
            'Informática' => 'Informática y programación.',
            'Literatura feminista' => 'Literatura y pensamiento feminista.',
            'Mecánica automotriz' => 'Mecánica y tecnología automotriz.',
            'Política chilena' => 'Política e historia de Chile.',
            'Cuerpo humano' => 'Anatomía y divulgación sobre el cuerpo humano.',
            'Arte' => 'Historia del arte y apreciación artística.',
            'Geografía' => 'Geografía, mapas y exploración del mundo.',
        ];

        $categories = collect($categoryDescriptions)->map(
            fn (string $description, string $name): Category => Category::query()->firstOrCreate(
                ['name' => $name],
                ['description' => $description, 'status' => 'active'],
            ),
        );

        $catalogDefinitions = [
            ['Novela', 'El amor en los tiempos del cólera', 'Gabriel García Márquez'],
            ['Ciencia', 'El gen egoísta', 'Richard Dawkins'],
            ['Historia', 'Sapiens: De animales a dioses', 'Yuval Noah Harari'],
            ['Fantasía', 'El nombre del viento', 'Patrick Rothfuss'],
            ['Infantil', 'Matilda', 'Roald Dahl'],
            ['Informática', 'Clean Code: Manual de estilo para el desarrollo ágil de software', 'Robert C. Martin'],
            ['Literatura feminista', 'Todos deberíamos ser feministas', 'Chimamanda Ngozi Adichie'],
            ['Mecánica automotriz', 'Arias-Paz: Manual de automóviles', 'Manuel Arias-Paz'],
            ['Política chilena', 'La historia oculta del régimen militar', 'Ascanio Cavallo, Manuel Salazar y Óscar Sepúlveda'],
            ['Cuerpo humano', 'El cuerpo humano: una guía para ocupantes', 'Bill Bryson'],
            ['Arte', 'La historia del arte', 'E. H. Gombrich'],
            ['Arte', 'Modos de ver', 'John Berger'],
            ['Geografía', 'Prisioneros de la geografía', 'Tim Marshall'],
            ['Geografía', 'La venganza de la geografía', 'Robert D. Kaplan'],
        ];

        foreach ($catalogDefinitions as [$categoryName, $title, $author]) {
            Book::query()->firstOrCreate(
                ['title' => $title, 'author' => $author],
                ['category_id' => $categories[$categoryName]->getKey(), 'stock' => 5],
            );
        }
    }
}
