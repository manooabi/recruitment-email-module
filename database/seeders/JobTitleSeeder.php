<?php

namespace Database\Seeders;

use App\Models\JobTitle;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JobTitleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
    JobTitle::create(['title' => 'Senior Software Engineer – React & Laravel']);
    JobTitle::create(['title' => 'HR Assistant']);
    JobTitle::create(['title' => 'Admin executive']);
    JobTitle::create(['title' => 'Mobile Developer']);
    }
}
