<?php

namespace App\Services\Connectors;

use App\Models\Project;
use App\Support\DeterministicRng;
use Carbon\CarbonImmutable;
use RuntimeException;

final class KeywordComConnector
{
    /**
     * Deterministic MOCK Keyword.com data.
     *
     * @return array<string, mixed>
     */
    public function queryReport(Project $project, CarbonImmutable $periodStart, CarbonImmutable $periodEnd): array
    {
        if (! $project->enable_keyword_com) {
            throw new RuntimeException('Keyword.com is disabled for this project.');
        }

        if (! $project->keyword_com_report_url) {
            throw new RuntimeException('Keyword.com is not configured (missing keyword_com_report_url).');
        }

        $seed = "keywordcom:{$project->id}:{$periodStart->format('Y-m')}";
        $rng = new DeterministicRng($seed);
        $rngLy = new DeterministicRng($seed.':ly');

        $tracked = $rng->nextInt(25, 240);
        $top3 = $rng->nextInt(1, (int) max(1, $tracked * 0.18));
        $top10 = $rng->nextInt($top3, (int) max($top3, $tracked * 0.45));
        $top20 = $rng->nextInt($top10, (int) max($top10, $tracked * 0.70));
        $avgPos = $rng->nextFloat(6.0, 32.0, 1);

        $trackedLy = (int) round($tracked * $rngLy->nextFloat(0.8, 1.2, 2));
        $top3Ly = (int) round($top3 * $rngLy->nextFloat(0.7, 1.3, 2));
        $top10Ly = (int) round($top10 * $rngLy->nextFloat(0.7, 1.3, 2));
        $top20Ly = (int) round($top20 * $rngLy->nextFloat(0.7, 1.3, 2));
        $avgPosLy = $rngLy->nextFloat(6.0, 32.0, 1);

        $keywords = [
            'seo agency',
            'content marketing',
            'ppc agency',
            'ga4 consultant',
            'technical seo audit',
            'local seo services',
            'google ads management',
            'marketing reporting dashboard',
        ];
        $rows = [];
        foreach ($keywords as $kw) {
            $rows[] = [
                'keyword' => $kw,
                'position' => $rng->nextInt(1, 65),
                'positionLastYear' => $rngLy->nextInt(1, 65),
                'searchVolume' => $rng->nextInt(90, 12_000),
            ];
        }
        usort($rows, fn ($a, $b) => $a['position'] <=> $b['position']);

        return [
            'keywordCom' => [
                'thisMonth' => [
                    'trackedKeywords' => $tracked,
                    'top3' => $top3,
                    'top10' => $top10,
                    'top20' => $top20,
                    'avgPosition' => $avgPos,
                ],
                'lastYear' => [
                    'trackedKeywords' => $trackedLy,
                    'top3' => $top3Ly,
                    'top10' => $top10Ly,
                    'top20' => $top20Ly,
                    'avgPosition' => $avgPosLy,
                ],
                'breakdowns' => [
                    'keywords' => $rows,
                ],
            ],
        ];
    }
}

