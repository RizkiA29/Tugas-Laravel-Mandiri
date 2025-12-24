<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder{
    public function run(){
        DB::table('users')->insert([
            ['name'=>'Admin','email'=>'admin@example.com','password'=>Hash::make('password'),'role'=>'admin','created_at'=>now(),'updated_at'=>now()],
            ['name'=>'HR','email'=>'hr@example.com','password'=>Hash::make('password'),'role'=>'hr','created_at'=>now(),'updated_at'=>now()],
            ['name'=>'Manager','email'=>'manager@example.com','password'=>Hash::make('password'),'role'=>'manager','created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}
