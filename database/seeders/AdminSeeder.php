<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Admin::truncate();
        
        $pwd    = "Admin123#";
        //User::truncate();
        $str    = rand();
        $random = md5($str);

        Admin::insert(     
            [
                'email'         => 'admin@gmail.com',
                //'password'      => Hash::make($pwd),
                'password'      => bcrypt($pwd),
                'created_at'    => utcTime()  
            ]
        ); 
    }
}
