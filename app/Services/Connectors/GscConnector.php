<?php

namespace App\Services\Connectors;

use App\Models\Project;
use App\Support\DeterministicRng;
use Carbon\CarbonImmutable;
use RuntimeException;

final class GscConnector
{
    /**
     * Deterministic MOCK GSC data.
     *
     * @return array<string, mixed>
     */
    public function queryReport(Project $project, CarbonImmutable $periodStart, CarbonImmutable $periodEnd): array
    {
        if (! $project->gsc_site_url) {
            throw new RuntimeException('GSC is not configured (missing gsc_site_url).');
        }

        $seed = "gsc:{$project->id}:{$periodStart->format('Y-m')}";
        $rng = new DeterministicRng($seed);
        $rngLy = new DeterministicRng($seed.':ly');

        $impressions = $rng->nextInt(18_000, 140_000);
        $ctr = $rng->nextFloat(1.1, 4.8, 2);
        $clicks = (int) round($impressions * ($ctr / 100));
        $position = $rng->nextFloat(9.5, 32.0, 1);

        $impressionsLy = (int) round($impressions * $rngLy->nextFloat(0.75, 1.25, 2));
        $ctrLy = $rngLy->nextFloat(1.1, 4.8, 2);
        $clicksLy = (int) round($impressionsLy * ($ctrLy / 100));
        $positionLy = $rngLy->nextFloat(9.5, 32.0, 1);

        $queries = [
            'brand + services',
            'best marketing agency',
            'seo audit',
            'google analytics help',
            'ppc management',
            'content strategy',
            'local seo',
        ];
        $topQueries = [];
        foreach ($queries as $q) {
            $topQueries[] = [
                'query' => $q,
                'clicks' => $rng->nextInt(5, 180),
                'impressions' => $rng->nextInt(250, 8_000),
                'ctrPct' => $rng->nextFloat(0.5, 6.0, 2),
                'positionAvg' => $rng->nextFloat(3.0, 45.0, 1),
            ];
        }
        usort($topQueries, fn ($a, $b) => $b['clicks'] <=> $a['clicks']);

        $pages = [
            '/',
            '/services',
            '/blog/seo-audit-checklist',
            '/blog/ga4-setup',
            '/pricing',
            '/case-studies',
        ];
        $topPages = [];
        foreach ($pages as $p) {
            $topPages[] = [
                'page' => $p,
                'clicks' => $rng->nextInt(3, 220),
                'impressions' => $rng->nextInt(200, 12_000),
                'ctrPct' => $rng->nextFloat(0.5, 6.0, 2),
                'positionAvg' => $rng->nextFloat(3.0, 45.0, 1),
            ];
        }
        usort($topPages, fn ($a, $b) => $b['clicks'] <=> $a['clicks']);

        return [
            'seo' => [
                'thisMonth' => [
                    'clicks' => $clicks,
                    'impressions' => $impressions,
                    'ctrPct' => $ctr,
                    'positionAvg' => $position,
                ],
                'lastYear' => [
                    'clicks' => $clicksLy,
                    'impressions' => $impressionsLy,
                    'ctrPct' => $ctrLy,
                    'positionAvg' => $positionLy,
                ],
                'breakdowns' => [
                    'topQueries' => $topQueries,
                    'topPages' => $topPages,
                ],
            ],
        ];
    }
}

