<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Page;

class PageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Page::truncate();

        Page::insert(     
            [
                'slug'        => 'about',
                'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur pretium nisl velit, a lobortis lorem facilisis quis. Mauris pulvinar nunc eget nunc rhoncus congue. Nam in ultricies mauris. Cras tincidunt, risus in sollicitudin sollicitudin, diam erat pulvinar sem, vel consectetur nisl est vel lorem.',
            ]
        );
        Page::insert(     
            [
                'slug'        => 'privacy',
                'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur pretium nisl velit, a lobortis lorem facilisis quis. Mauris pulvinar nunc eget nunc rhoncus congue. Nam in ultricies mauris. Cras tincidunt, risus in sollicitudin sollicitudin, diam erat pulvinar sem, vel consectetur nisl est vel lorem.',
            ]
        );
        Page::insert(     
            [
                'slug'        => 'term',
                'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur pretium nisl velit, a lobortis lorem facilisis quis. Mauris pulvinar nunc eget nunc rhoncus congue. Nam in ultricies mauris. Cras tincidunt, risus in sollicitudin sollicitudin, diam erat pulvinar sem, vel consectetur nisl est vel lorem.',
            ]
        );
        Page::insert(     
            [
                'slug'        => 'imprint',
                'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur pretium nisl velit, a lobortis lorem facilisis quis. Mauris pulvinar nunc eget nunc rhoncus congue. Nam in ultricies mauris. Cras tincidunt, risus in sollicitudin sollicitudin, diam erat pulvinar sem, vel consectetur nisl est vel lorem.',
            ]
        );
        Page::insert(     
            [
                'slug'        => 'disclaimer',
                'description' => 'Lorem ipsum dolor sit amet, consectetur adipiscing elit. Curabitur pretium nisl velit, a lobortis lorem facilisis quis. Mauris pulvinar nunc eget nunc rhoncus congue. Nam in ultricies mauris. Cras tincidunt, risus in sollicitudin sollicitudin, diam erat pulvinar sem, vel consectetur nisl est vel lorem.',
            ]
        );
    }
}
