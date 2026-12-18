<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class InitialAdminSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(['email'=>'admin@techsupport.test'],['name'=>'Administrador de laboratorio','password'=>Hash::make('AdminLab2026!'),'role'=>'admin']);
        User::firstOrCreate(['email'=>'instructor@techsupport.test'],['name'=>'Instructor de prueba','password'=>Hash::make('Instructor2026!'),'role'=>'instructor']);
        User::firstOrCreate(['email'=>'aprendiz@techsupport.test'],['name'=>'Aprendiz de prueba','password'=>Hash::make('Aprendiz2026!'),'role'=>'aprendiz']);
    }
}
