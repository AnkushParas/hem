<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Choice;

class ChoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        Choice::truncate();

        Choice::insert(     
            [
                'choice_img'  => 'manage-anxiety.png',
                'choice_img_active'  => 'manage-anxiety-dark.png',
                'choice_name' => 'Reduce Stress',
            ]
        ); 
        Choice::insert( 
            [
                'choice_img'  => 'target.png',
                'choice_img_active'  => 'target-dark.png',
                'choice_name' => 'Achieve Personal Goals',
            ]
        );
        Choice::insert( 
            [
                'choice_img'  => 'manage-anxiety.png',
                'choice_img_active'  => 'manage-anxiety-dark.png',
                'choice_name' => 'Manage Anxiety',
            ]
        );
        Choice::insert( 
            [
                'choice_img'  => 'improve-sleep.png',
                'choice_img_active'  => 'improve-sleep-dark.png',
                'choice_name' => 'Improve Sleep',
            ]
        );
        Choice::insert( 
            [
                'choice_img'  => 'increase-happiness.png',
                'choice_img_active'  => 'increase-happiness-dark.png',
                'choice_name' => 'Increase Happiness',
            ]
        );
        Choice::insert( 
            [
                'choice_img'  => 'postive-mindset.png',
                'choice_img_active'  => 'postive-mindset-dark.png',
                'choice_name' => 'Positive Happiness',
            ]
        );
    }
}
