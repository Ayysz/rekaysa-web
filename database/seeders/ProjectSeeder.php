<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Projects;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Projects::insert([
            [
                "title" => "Sistem ERP",
                "description" => "Sistem ERP untuk perusahaan manufacturing",
                "technology" => "Laravel, PHP",
                "image" => "erp.png",
                "status" => "active",
            ],
            [
                "title" => "Sistem HRIS",
                "description" => "Sistem HRIS untuk perusahaan manufacturing",
                "technology" => "nextjs, node.js",
                "image" => "hris.png",
                "status" => "complete",
            ],
            [
                "title" => "Sistem scm",
                "description" => "Sistem scm untuk perusahaan manufacturing",
                "technology" => "Laravel, PHP",
                "image" => "scm.png",
                "status" => "in_progress",
            ],
            [
                "title" => "Sistem WMS", // warehouse management system
                "description" => "Sistem WMS untuk perusahaan manufacturing",
                "technology" => "Codeignitier, PHP",
                "image" => "wms.png",
                "status" => "active",
            ]
        ]);
    }
}
