<?php

namespace App\Services\Reports;

use App\Models\MonthlyReport;
use App\Models\Project;
use App\Services\Connectors\Ga4Connector;
use App\Services\Connectors\GoogleAdsConnector;
use App\Services\Connectors\GscConnector;
use App\Services\Connectors\KeywordComConnector;
use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

final class MonthlyReportGenerator
{
    public function __construct(
        private readonly Ga4Connector $ga4,
        private readonly GscConnector $gsc,
        private readonly GoogleAdsConnector $ads,
        private readonly KeywordComConnector $keywordCom,
    ) {
    }

    public function generate(Project $project, int $year, int $month, bool $regenerate = false): MonthlyReport
    {
        $periodStart = CarbonImmutable::create($year, $month, 1)->startOfDay();
        $periodEnd = $periodStart->endOfMonth()->startOfDay();

        /** @var MonthlyReport $report */
        $report = MonthlyReport::query()->updateOrCreate(
            ['project_id' => $project->id, 'year' => $year, 'month' => $month],
            [
                'period_start' => $periodStart->toDateString(),
                'period_end' => $periodEnd->toDateString(),
                'status' => 'GENERATING',
                'generated_at' => null,
                'data_json' => ['status' => 'GENERATING'],
                'error_json' => null,
            ],
        );

        try {
            $result = $this->buildData($project, $periodStart, $periodEnd);

            $report->fill([
                'status' => $result['status'],
                'generated_at' => now(),
                'data_json' => $result['data_json'],
                'error_json' => null,
            ])->save();
        } catch (Throwable $e) {
            $report->fill([
                'status' => 'ERROR',
                'generated_at' => now(),
                'data_json' => ['status' => 'ERROR'],
                'error_json' => [
                    'message' => $e->getMessage(),
                    'exception' => $e::class,
                ],
            ])->save();
        }

        return $report->refresh();
    }

    /**
     * @return array{status: 'READY'|'PARTIAL', data_json: array<string, mixed>}
     */
    private function buildData(Project $project, CarbonImmutable $periodStart, CarbonImmutable $periodEnd): array
    {
        $sections = [
            'visitorsOverview' => $this->baseSection(['users', 'sessions', 'pageviews', 'avgSessionDurationSec', 'bounceRatePct'], [
                'dailyUsers' => [],
                'dailySessions' => [],
            ]),
            'channelsBreakdown' => $this->baseSection(['sessions'], [
                'channels' => [],
            ]),
            'behavior' => $this->baseSection(['pagesPerSession', 'avgTimeOnPageSec'], [
                'topPages' => [],
            ]),
            'sales' => $this->baseSection(['adSpend', 'adClicks', 'adConversions', 'adRevenue', 'adRoas'], [
                'campaigns' => [],
            ]),
            'goals' => $this->baseSection(['conversions', 'conversionRatePct'], [
                'goals' => [],
            ]),
            'seo' => $this->baseSection(['clicks', 'impressions', 'ctrPct', 'positionAvg'], [
                'topQueries' => [],
                'topPages' => [],
            ]),
            'keywordCom' => $this->baseSection(['trackedKeywords', 'top3', 'top10', 'top20', 'avgPosition'], [
                'keywords' => [],
            ]),
            'demographics' => $this->baseSection(['users'], [
                'countries' => [],
            ]),
        ];

        $errors = [];
        $hadAnyData = false;

        // GA4
        try {
            $ga4 = $this->ga4->queryReport($project, $periodStart, $periodEnd);
            foreach (['visitorsOverview', 'channelsBreakdown', 'behavior', 'goals', 'demographics'] as $key) {
                if (isset($ga4[$key])) {
                    $sections[$key] = $this->withChangePct($this->mergeSection($sections[$key], $ga4[$key]));
                }
            }
            $hadAnyData = true;
        } catch (Throwable $e) {
            $errors['ga4'] = $e->getMessage();
        }

        // GSC
        try {
            $gsc = $this->gsc->queryReport($project, $periodStart, $periodEnd);
            if (isset($gsc['seo'])) {
                $sections['seo'] = $this->withChangePct($this->mergeSection($sections['seo'], $gsc['seo']));
                $hadAnyData = true;
            }
        } catch (Throwable $e) {
            $errors['gsc'] = $e->getMessage();
        }

        // Google Ads (drives sales section)
        if ($project->show_sales_section) {
            try {
                $ads = $this->ads->queryReport($project, $periodStart, $periodEnd);
                if (isset($ads['sales'])) {
                    $sections['sales'] = $this->withChangePct($this->mergeSection($sections['sales'], $ads['sales']));
                    $hadAnyData = true;
                }
            } catch (Throwable $e) {
                $errors['google_ads'] = $e->getMessage();
            }
        }

        // Keyword.com
        try {
            $kw = $this->keywordCom->queryReport($project, $periodStart, $periodEnd);
            if (isset($kw['keywordCom'])) {
                $sections['keywordCom'] = $this->withChangePct($this->mergeSection($sections['keywordCom'], $kw['keywordCom']));
                $hadAnyData = true;
            }
        } catch (Throwable $e) {
            $errors['keyword_com'] = $e->getMessage();
        }

        if (! $hadAnyData) {
            throw new RuntimeException('All connectors failed; no report data could be generated.');
        }

        // Always ensure changePct exists
        foreach (array_keys($sections) as $key) {
            $sections[$key] = $this->withChangePct($sections[$key]);
        }

        $dataJson = [
            ...$sections,
            'generated' => [
                'mode' => 'mock',
                'project_id' => $project->id,
                'period' => [
                    'start' => $periodStart->toDateString(),
                    'end' => $periodEnd->toDateString(),
                ],
            ],
        ];

        if ($errors !== []) {
            $dataJson['errors'] = $errors;
            return ['status' => 'PARTIAL', 'data_json' => $dataJson];
        }

        return ['status' => 'READY', 'data_json' => $dataJson];
    }

    /**
     * @param array<int, string> $metricKeys
     * @param array<string, array<int, mixed>> $breakdowns
     * @return array{thisMonth: array<string, mixed>, lastYear: array<string, mixed>, changePct: array<string, mixed>, breakdowns?: array<string, mixed>}
     */
    private function baseSection(array $metricKeys, array $breakdowns = []): array
    {
        $nullMetrics = [];
        foreach ($metricKeys as $k) {
            $nullMetrics[$k] = null;
        }

        $section = [
            'thisMonth' => $nullMetrics,
            'lastYear' => $nullMetrics,
            'changePct' => $this->computeChangePct($nullMetrics, $nullMetrics),
        ];

        if ($breakdowns !== []) {
            $section['breakdowns'] = $breakdowns;
        }

        return $section;
    }

    /**
     * @param array<string, mixed> $base
     * @param array<string, mixed> $incoming
     * @return array<string, mixed>
     */
    private function mergeSection(array $base, array $incoming): array
    {
        $out = $base;
        foreach (['thisMonth', 'lastYear'] as $bucket) {
            if (isset($incoming[$bucket]) && is_array($incoming[$bucket])) {
                $out[$bucket] = array_replace($out[$bucket] ?? [], $incoming[$bucket]);
            }
        }

        if (isset($incoming['breakdowns']) && is_array($incoming['breakdowns'])) {
            $out['breakdowns'] = array_replace_recursive($out['breakdowns'] ?? [], $incoming['breakdowns']);
        }

        return $out;
    }

    /**
     * @param array<string, mixed> $section
     * @return array<string, mixed>
     */
    private function withChangePct(array $section): array
    {
        $thisMonth = is_array($section['thisMonth'] ?? null) ? $section['thisMonth'] : [];
        $lastYear = is_array($section['lastYear'] ?? null) ? $section['lastYear'] : [];
        $section['changePct'] = $this->computeChangePct($thisMonth, $lastYear);
        return $section;
    }

    /**
     * @param array<string, mixed> $thisMonth
     * @param array<string, mixed> $lastYear
     * @return array<string, float|null>
     */
    private function computeChangePct(array $thisMonth, array $lastYear): array
    {
        $out = [];
        foreach ($thisMonth as $k => $v) {
            $ly = $lastYear[$k] ?? null;
            if (! is_numeric($v) || ! is_numeric($ly) || (float) $ly === 0.0) {
                $out[$k] = null;
                continue;
            }
            $out[$k] = round(((float) $v - (float) $ly) / (float) $ly * 100, 2);
        }
        return $out;
    }
}

