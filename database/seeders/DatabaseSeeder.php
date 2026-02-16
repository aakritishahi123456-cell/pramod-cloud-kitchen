<?php

use Illuminate\Database\Seeder;
use Illuminate\Database\Eloquent\Model;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        Model::unguard();
        
        // Run the admin seeder
        $this->call(AdminSeeder::class);
        
        Model::reguard();
    }
}
