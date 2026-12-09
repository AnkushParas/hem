<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\SubCategory;

class SubCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        SubCategory::truncate();

        SubCategory::insert(     
            [
                'sub_category_img'  => 'increase-happiness.png',
                'sub_category_name' => 'Success SubCategory 1',
                'category_id'       => 1,
            ]
        );
        SubCategory::insert(     
            [
                'sub_category_img'  => 'target.png',
                'sub_category_name' => 'Success SubCategory 2',
                'category_id'       => 1,
            ]
        );
        SubCategory::insert(     
            [
                'sub_category_img'  => 'increase-happiness.png',
                'sub_category_name' => 'Abundance SubCategory 1',
                'category_id'       => 2,
            ]
        );
        SubCategory::insert(     
            [
                'sub_category_img'  => 'target.png',
                'sub_category_name' => 'Abundance SubCategory 2',
                'category_id'       => 2,
            ]
        );
        SubCategory::insert(     
            [
                'sub_category_img'  => 'increase-happiness.png',
                'sub_category_name' => 'Relationships SubCategory 1',
                'category_id'       => 3,
            ]
        );
        SubCategory::insert(     
            [
                'sub_category_img'  => 'target.png',
                'sub_category_name' => 'Relationships SubCategory 2',
                'category_id'       => 3,
            ]
        );
        SubCategory::insert(     
            [
                'sub_category_img'  => 'increase-happiness.png',
                'sub_category_name' => 'Health SubCategory 1',
                'category_id'       => 4,
            ]
        );
        SubCategory::insert(     
            [
                'sub_category_img'  => 'target.png',
                'sub_category_name' => 'Health SubCategory 2',
                'category_id'       => 4,
            ]
        );
        SubCategory::insert(     
            [
                'sub_category_img'  => 'increase-happiness.png',
                'sub_category_name' => 'feelings SubCategory 1',
                'category_id'       => 5,
            ]
        );
        SubCategory::insert(     
            [
                'sub_category_img'  => 'target.png',
                'sub_category_name' => 'feelings SubCategory 2',
                'category_id'       => 5,
            ]
        );
        SubCategory::insert(     
            [
                'sub_category_img'  => 'increase-happiness.png',
                'sub_category_name' => 'Self Image SubCategory 1',
                'category_id'       => 6,
            ]
        );
        SubCategory::insert(     
            [
                'sub_category_img'  => 'target.png',
                'sub_category_name' => 'Self Image SubCategory 2',
                'category_id'       => 6,
            ]
        );
        SubCategory::insert(     
            [
                'sub_category_img'  => 'increase-happiness.png',
                'sub_category_name' => 'Spirtuality SubCategory 1',
                'category_id'       => 7,
            ]
        );
        SubCategory::insert(     
            [
                'sub_category_img'  => 'target.png',
                'sub_category_name' => 'Spirtuality SubCategory 2',
                'category_id'       => 7,
            ]
        );
        SubCategory::insert(     
            [
                'sub_category_img'  => 'increase-happiness.png',
                'sub_category_name' => 'addictions SubCategory 1',
                'category_id'       => 8,
            ]
        );
        SubCategory::insert(     
            [
                'sub_category_img'  => 'target.png',
                'sub_category_name' => 'addictions SubCategory 2',
                'category_id'       => 8,
            ]
        );
        SubCategory::insert(     
            [
                'sub_category_img'  => 'increase-happiness.png',
                'sub_category_name' => 'topics SubCategory 1',
                'category_id'       => 9,
            ]
        );
        SubCategory::insert(     
            [
                'sub_category_img'  => 'target.png',
                'sub_category_name' => 'topics SubCategory 2',
                'category_id'       => 9,
            ]
        );
    }
}
