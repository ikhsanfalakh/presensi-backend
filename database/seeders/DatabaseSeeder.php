<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Faker\Factory as Faker;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        
        User::factory()->create([
            'name'      => 'Administrator',
            'email'     => 'admin@demo.com',
            'phone'     => $faker->numerify('628###########'),
            'password'  => Hash::make('admin'),
        ]);
        
        User::factory()->create([
            'name'      => 'Staff',
            'email'     => 'staff@demo.com',
            'phone'     => $faker->numerify('628###########'),
            'password'  => Hash::make('demo'),
        ]);

        // data dummy for company
        \App\Models\Company::create([
            'name'      => $faker->company,
            'email'     => $faker->companyEmail,
            'address'   => $faker->address,
            'phone'     => $faker->numerify('628###########'),
            'latitude'  => '-7.85558', 
            'longitude' => '110.34360',
            'radius_km' => '0.2',
            'time_in'   => '08:00',
            'time_out'  => '17:00',
        ]);

        $this->call([
            AttendanceSeeder::class,
            PermissionSeeder::class,
        ]);
    }
}
