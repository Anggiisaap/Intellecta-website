<?php

   namespace Database\Seeders;

   use Illuminate\Database\Seeder;
   use App\Models\User;
   use Illuminate\Support\Facades\Hash;

   class AdminSeeder extends Seeder
   {
       public function run(): void
       {
           User::create([
               'name' => 'Super Admin Intellecta',
               'email' => 'admin@intellectafencing.com', // Silakan ganti sesuai email keinginan Anda
               'password' => Hash::make('password123'), // Password Anda (Akan otomatis dienkripsi di database)
           ]);
       }
   }