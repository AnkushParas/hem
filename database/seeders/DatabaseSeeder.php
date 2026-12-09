<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();
        $this->call([
            ChoiceSeeder::class,
            CategorySeeder::class,
            SubCategorySeeder::class,
            PageSeeder::class,
            FaqSeeder::class,
            AdminSeeder::class,
            BackgroundMusicCategorySeeder::class,
            BackgroundThemeCategorySeeder::class,
        ]);
    }
}
