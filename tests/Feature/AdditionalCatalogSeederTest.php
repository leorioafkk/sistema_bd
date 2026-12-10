<?php

namespace Tests\Feature;

use App\Models\Category;
use Database\Seeders\AdditionalCatalogSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AdditionalCatalogSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_catalog_seeding_is_repeatable_without_duplicates(): void
    {
        $this->seed(AdditionalCatalogSeeder::class);
        $this->seed(AdditionalCatalogSeeder::class);

        $this->assertDatabaseCount('categories', 12);
        $this->assertDatabaseCount('books', 14);
        $this->assertDatabaseHas('categories', ['name' => 'Arte']);
        $this->assertDatabaseHas('categories', ['name' => 'Geografía']);
        $this->assertDatabaseHas('books', [
            'title' => 'La historia del arte',
            'category_id' => Category::query()->where('name', 'Arte')->value('id'),
        ]);
    }
}
