<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

/**
 * ProjectSeeder
 * 
 * Seeds the database with sample projects.
 * 
 * @package Database\Seeders
 */
class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        $projects = [
            [
                'name' => 'Community Health Center',
                'description' => 'Building a new health center to serve the local community with medical services.',
            ],
            [
                'name' => 'Education Scholarship Program',
                'description' => 'Providing scholarships to underprivileged students for higher education.',
            ],
            [
                'name' => 'Clean Water Initiative',
                'description' => 'Installing clean water systems in rural areas to improve public health.',
            ],
            [
                'name' => 'Food Security Project',
                'description' => 'Establishing community gardens and food distribution programs.',
            ],
            [
                'name' => 'Housing Development',
                'description' => 'Building affordable housing units for low-income families.',
            ],
        ];

        foreach ($projects as $project) {
            Project::create($project);
        }
    }
}
