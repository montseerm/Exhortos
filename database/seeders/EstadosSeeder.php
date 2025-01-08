<?php

namespace Database\Seeders;

use App\Imports\EstadosImport;
use Illuminate\Database\Seeder;
use Maatwebsite\Excel\Facades\Excel;

class EstadosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Excel::import(new EstadosImport, 'Estados.xlsx', 'public');
    }
}
