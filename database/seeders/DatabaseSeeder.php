<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // User::factory(10)->create();

        DB::table('users')->insert([
           [ 'name' => 'Vanio Admin',
            'email' => 'vanioAdmin@gmail.com',
            'password' => Hash::make('password'),
            'status' => 'Activo',
            'phone_number' => '258824962036',
            'profile'=>'Admnistrador',
            'gender'=>'Masculino'
            ],

            [ 'name' => 'Vanio Corporate',
            'email' => 'vanioCor@gmail.com',
            'password' => Hash::make('password'),
            'phone_number' => '258824962036',
            'status' => 'Inactivo',
            'profile'=>'Corporativo',
            'gender'=>'Masculino'
         
            ],
            [ 'name' => 'aalafo',
            'email' => 'almeida.alafo@gmail.com',
            'password' => Hash::make('12345678'),
            'phone_number' => '258824962036',
            'status' => 'Activo',
            'profile'=>'Admnistrador',
            'gender'=>'Masculino'
         
            ],
            [ 'name' => 'Vanio Individual',
            'email' => 'vanioInd@gmail.com',
            'password' => Hash::make('password'),
            'phone_number' => '258820000000',
            'status' => 'Activo',
            'profile'=>'Individual',
            'gender'=>'Masculino'],
        ]);
    
    }
}
