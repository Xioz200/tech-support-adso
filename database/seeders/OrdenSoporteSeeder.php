<?php
namespace Database\Seeders;
use App\Models\OrdenSoporte;
use Illuminate\Database\Seeder;
class OrdenSoporteSeeder extends Seeder
{
    public function run(): void { OrdenSoporte::factory()->count(50)->create(); }
}
