<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        Category::truncate();

        Category::insert(     
            [
                'category_img'  => 'increase-happiness.png',
                'category_img_active' => 'increase-happiness-dark.png',
                'category_name' => 'Success & Motivation',
            ]
        ); 
        Category::insert( 
            [
                'category_img'  => 'target.png',
                'category_img_active' => 'target-dark.png',
                'category_name' => 'Abundance & Prosperity',
            ]
        );
        Category::insert( 
            [
                'category_img'  => 'manage-anxiety.png',
                'category_img_active' => 'manage-anxiety-dark.png',
                'category_name' => 'Love & Relationships',
            ]
        );
        Category::insert( 
            [
                'category_img'  => 'improve-sleep.png',
                'category_img_active' => 'improve-sleep-dark.png',
                'category_name' => 'Health and fitness',
            ]
        );
        Category::insert( 
            [
                'category_img'  => 'improve-sleep.png',
                'category_img_active' => 'improve-sleep-dark.png',
                'category_name' => 'Thoughts & feelings',
            ]
        );
        Category::insert( 
            [
                'category_img'  => 'ic-brain.png',
                'category_img_active' => 'ic-brain-dark.png',
                'category_name' => 'Self-image & self-love',
            ]
        );
        Category::insert( 
            [
                'category_img'  => 'improve-sleep.png',
                'category_img_active' => 'improve-sleep-dark.png',
                'category_name' => 'Spirtuality & energy',
            ]
        );
        Category::insert( 
            [
                'category_img'  => 'increase-happiness.png',
                'category_img_active' => 'increase-happiness-dark.png',
                'category_name' => 'Fears & addictions',
            ]
        );
        Category::insert( 
            [
                'category_img'  => 'improve-sleep.png',
                'category_img_active' => 'improve-sleep-dark.png',
                'category_name' => 'Special topics',
            ]
        );
    }
}
