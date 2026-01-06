<?php

namespace Database\Seeders;

use App\Models\MonthlyNote;
use App\Models\Project;
use App\Models\User;
use App\Services\Reports\MonthlyReportGenerator;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => 'admin123',
                'role' => 'ADMIN',
            ],
        );

        $user = User::query()->updateOrCreate(
            ['email' => 'user@example.com'],
            [
                'name' => 'Demo User',
                'password' => 'user123',
                'role' => 'USER',
            ],
        );

        $project = Project::query()->updateOrCreate(
            ['name' => 'Demo Project'],
            [
                'ga4_property_id' => '123456789',
                'gsc_site_url' => 'https://example.com/',
                'google_ads_customer_id' => '123-456-7890',
                'keyword_com_report_url' => 'https://keyword.com/report/demo',
                'show_sales_section' => true,
                'enable_google_ads' => true,
                'enable_keyword_com' => true,
            ],
        );

        $user->projects()->syncWithoutDetaching([$project->id]);

        MonthlyNote::query()->updateOrCreate(
            [
                'project_id' => $project->id,
                'year' => (int) now()->format('Y'),
                'month' => (int) now()->format('n'),
            ],
            [
                'work_summary_text' => 'Mock monthly work summary (Phase 1).',
                'tag_manager_goal_changes_text' => 'Mock Tag Manager goal changes (Phase 1).',
                'indexed_pages_manual' => 123,
            ],
        );

        /** @var MonthlyReportGenerator $generator */
        $generator = app(MonthlyReportGenerator::class);
        $generator->generate($project, (int) now()->format('Y'), (int) now()->format('n'), true);
    }
}
