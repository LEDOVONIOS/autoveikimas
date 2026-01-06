<?php

namespace App\Services\Connectors;

use App\Models\Project;
use App\Support\DeterministicRng;
use Carbon\CarbonImmutable;
use RuntimeException;

final class Ga4Connector
{
    /**
     * Deterministic MOCK GA4 data.
     *
     * @return array<string, mixed>
     */
    public function queryReport(Project $project, CarbonImmutable $periodStart, CarbonImmutable $periodEnd): array
    {
        if (! $project->ga4_property_id) {
            throw new RuntimeException('GA4 is not configured (missing ga4_property_id).');
        }

        $seed = "ga4:{$project->id}:{$periodStart->format('Y-m')}";
        $rng = new DeterministicRng($seed);

        $days = $periodStart->daysInMonth;
        $dailyUsers = [];
        $dailySessions = [];
        for ($d = 1; $d <= $days; $d++) {
            $date = $periodStart->setDay($d)->format('Y-m-d');
            $users = $rng->nextInt(60, 220);
            $sessions = (int) round($users * $rng->nextFloat(1.05, 1.55, 2));
            $dailyUsers[] = ['date' => $date, 'value' => $users];
            $dailySessions[] = ['date' => $date, 'value' => $sessions];
        }

        $usersTotal = array_sum(array_column($dailyUsers, 'value'));
        $sessionsTotal = array_sum(array_column($dailySessions, 'value'));
        $pageviewsTotal = (int) round($sessionsTotal * $rng->nextFloat(1.6, 2.8, 2));

        $thisMonth = [
            'users' => $usersTotal,
            'sessions' => $sessionsTotal,
            'pageviews' => $pageviewsTotal,
            'avgSessionDurationSec' => $rng->nextInt(65, 190),
            'bounceRatePct' => $rng->nextFloat(32, 62, 1),
        ];

        // Last year – similar magnitude but different seed
        $rngLy = new DeterministicRng($seed.':ly');
        $usersLy = (int) round($usersTotal * $rngLy->nextFloat(0.82, 1.18, 2));
        $sessionsLy = (int) round($sessionsTotal * $rngLy->nextFloat(0.82, 1.18, 2));
        $pageviewsLy = (int) round($pageviewsTotal * $rngLy->nextFloat(0.82, 1.18, 2));
        $lastYear = [
            'users' => $usersLy,
            'sessions' => $sessionsLy,
            'pageviews' => $pageviewsLy,
            'avgSessionDurationSec' => $rngLy->nextInt(65, 190),
            'bounceRatePct' => $rngLy->nextFloat(32, 62, 1),
        ];

        $channels = [
            'Organic Search',
            'Direct',
            'Referral',
            'Paid Search',
            'Social',
            'Email',
        ];
        $channelBreakdown = [];
        $remaining = $sessionsTotal;
        foreach ($channels as $i => $channel) {
            $value = ($i === array_key_last($channels))
                ? $remaining
                : min($remaining, $rng->nextInt(0, (int) round($sessionsTotal * 0.35)));
            $remaining -= $value;
            $channelBreakdown[] = ['channel' => $channel, 'sessions' => $value];
        }

        $topPages = [];
        $pageSlugs = ['/','/services','/pricing','/blog','/contact','/case-studies','/about'];
        foreach ($pageSlugs as $slug) {
            $topPages[] = ['path' => $slug, 'pageviews' => $rng->nextInt(120, 2200)];
        }
        usort($topPages, fn ($a, $b) => $b['pageviews'] <=> $a['pageviews']);

        $countries = [
            'United States',
            'United Kingdom',
            'Canada',
            'Australia',
            'Germany',
            'France',
            'India',
        ];
        $countryBreakdown = [];
        $remainingUsers = $usersTotal;
        foreach ($countries as $i => $country) {
            $value = ($i === array_key_last($countries))
                ? $remainingUsers
                : min($remainingUsers, $rng->nextInt(0, (int) round($usersTotal * 0.30)));
            $remainingUsers -= $value;
            $countryBreakdown[] = ['country' => $country, 'users' => $value];
        }

        $goalNames = ['Contact form', 'Phone clicks', 'Newsletter signups', 'Demo requests'];
        $goals = [];
        $conversions = 0;
        foreach ($goalNames as $goal) {
            $count = $rng->nextInt(4, 55);
            $goals[] = ['goal' => $goal, 'conversions' => $count];
            $conversions += $count;
        }

        return [
            'visitorsOverview' => [
                'thisMonth' => $thisMonth,
                'lastYear' => $lastYear,
                'breakdowns' => [
                    'dailyUsers' => $dailyUsers,
                    'dailySessions' => $dailySessions,
                ],
            ],
            'channelsBreakdown' => [
                'thisMonth' => ['sessions' => $sessionsTotal],
                'lastYear' => ['sessions' => $sessionsLy],
                'breakdowns' => [
                    'channels' => $channelBreakdown,
                ],
            ],
            'behavior' => [
                'thisMonth' => [
                    'pagesPerSession' => $rng->nextFloat(1.4, 3.2, 2),
                    'avgTimeOnPageSec' => $rng->nextInt(25, 105),
                ],
                'lastYear' => [
                    'pagesPerSession' => $rngLy->nextFloat(1.4, 3.2, 2),
                    'avgTimeOnPageSec' => $rngLy->nextInt(25, 105),
                ],
                'breakdowns' => [
                    'topPages' => $topPages,
                ],
            ],
            'goals' => [
                'thisMonth' => [
                    'conversions' => $conversions,
                    'conversionRatePct' => $sessionsTotal > 0 ? round(($conversions / $sessionsTotal) * 100, 2) : null,
                ],
                'lastYear' => [
                    'conversions' => (int) round($conversions * $rngLy->nextFloat(0.8, 1.2, 2)),
                    'conversionRatePct' => $sessionsLy > 0 ? round((($conversions * 0.9) / $sessionsLy) * 100, 2) : null,
                ],
                'breakdowns' => [
                    'goals' => $goals,
                ],
            ],
            'demographics' => [
                'thisMonth' => ['users' => $usersTotal],
                'lastYear' => ['users' => $usersLy],
                'breakdowns' => [
                    'countries' => $countryBreakdown,
                ],
            ],
        ];
    }
}

