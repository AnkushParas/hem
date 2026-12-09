<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\BackgroundMusicCategory;

class BackgroundMusicCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        BackgroundMusicCategory::truncate();

        BackgroundMusicCategory::insert(     
            [
                'background_music_category_name'    => 'Wellness',
            ]
        );
        BackgroundMusicCategory::insert(     
            [
                'background_music_category_name'    => 'Safety & Measures',
            ]
        );
    }
}
