<?php

namespace App\Services\Connectors;

use App\Models\Project;
use App\Support\DeterministicRng;
use Carbon\CarbonImmutable;
use RuntimeException;

final class GoogleAdsConnector
{
    /**
     * Deterministic MOCK Google Ads data.
     *
     * @return array<string, mixed>
     */
    public function queryReport(Project $project, CarbonImmutable $periodStart, CarbonImmutable $periodEnd): array
    {
        if (! $project->enable_google_ads) {
            throw new RuntimeException('Google Ads is disabled for this project.');
        }

        if (! $project->google_ads_customer_id) {
            throw new RuntimeException('Google Ads is not configured (missing google_ads_customer_id).');
        }

        $seed = "ads:{$project->id}:{$periodStart->format('Y-m')}";
        $rng = new DeterministicRng($seed);
        $rngLy = new DeterministicRng($seed.':ly');

        $spend = $rng->nextFloat(350.0, 4200.0, 2);
        $clicks = $rng->nextInt(120, 2400);
        $conversions = $rng->nextInt(6, 140);
        $revenue = round($conversions * $rng->nextFloat(60.0, 320.0, 2), 2);

        $spendLy = round($spend * $rngLy->nextFloat(0.7, 1.3, 2), 2);
        $clicksLy = (int) round($clicks * $rngLy->nextFloat(0.7, 1.3, 2));
        $conversionsLy = (int) round($conversions * $rngLy->nextFloat(0.7, 1.3, 2));
        $revenueLy = round($conversionsLy * $rngLy->nextFloat(60.0, 320.0, 2), 2);

        $campaignNames = [
            'Brand Search',
            'Non-brand Search',
            'Remarketing',
            'Competitor Search',
        ];
        $campaigns = [];
        foreach ($campaignNames as $name) {
            $cSpend = $rng->nextFloat(40.0, max(60.0, $spend / 2), 2);
            $cConv = $rng->nextInt(0, (int) max(1, $conversions / 2));
            $campaigns[] = [
                'campaign' => $name,
                'spend' => $cSpend,
                'conversions' => $cConv,
                'revenue' => round($cConv * $rng->nextFloat(60.0, 320.0, 2), 2),
            ];
        }
        usort($campaigns, fn ($a, $b) => $b['spend'] <=> $a['spend']);

        return [
            'sales' => [
                'thisMonth' => [
                    'adSpend' => $spend,
                    'adClicks' => $clicks,
                    'adConversions' => $conversions,
                    'adRevenue' => $revenue,
                    'adRoas' => $spend > 0 ? round($revenue / $spend, 2) : null,
                ],
                'lastYear' => [
                    'adSpend' => $spendLy,
                    'adClicks' => $clicksLy,
                    'adConversions' => $conversionsLy,
                    'adRevenue' => $revenueLy,
                    'adRoas' => $spendLy > 0 ? round($revenueLy / $spendLy, 2) : null,
                ],
                'breakdowns' => [
                    'campaigns' => $campaigns,
                ],
            ],
        ];
    }
}

