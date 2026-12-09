<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BackgroundThemeCategory;

class BackgroundThemeCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        BackgroundThemeCategory::truncate();

        BackgroundThemeCategory::insert(     
            [
                'background_theme_category_name'    => 'Nature',
            ]
        );
        BackgroundThemeCategory::insert(     
            [
                'background_theme_category_name'    => 'Environment',
            ]
        );
    }
}
