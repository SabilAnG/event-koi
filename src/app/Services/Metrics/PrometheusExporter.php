<?php

namespace App\Services\Metrics;

use App\Models\Event;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\Score;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Render application metrics in Prometheus text exposition format.
 *
 * Endpoint: GET /metrics (gated by token if METRICS_TOKEN is set).
 *
 * Counters tetap monotonic-ish via SELECT COUNT, gauge update setiap scrape.
 * Untuk volume tinggi pertimbangkan caching ringan (HTTP 200 cache).
 */
class PrometheusExporter
{
    public function render(): string
    {
        $lines = [];

        // App info
        $this->addInfo($lines, 'koi_app_info', 'Application build information', [
            'app' => (string) config('app.name'),
            'env' => (string) app()->environment(),
            'php' => PHP_VERSION,
        ]);

        // Users
        $this->addGauge($lines, 'koi_users_total', 'Total user accounts',
            (int) User::query()->count(),
        );

        // Events by status
        $rows = Event::query()
            ->withoutGlobalScopes()
            ->selectRaw('status, COUNT(*) c')
            ->groupBy('status')
            ->get();
        $this->addGaugeFamily($lines, 'koi_events_total', 'Events grouped by status', $rows->map(fn ($r) => [
            'labels' => ['status' => $this->scalar($r->status)],
            'value'  => (int) $r->c,
        ]));

        // Registrations by status
        $rows = Registration::query()
            ->selectRaw('status, COUNT(*) c')
            ->groupBy('status')
            ->get();
        $this->addGaugeFamily($lines, 'koi_registrations_total', 'Registrations grouped by status', $rows->map(fn ($r) => [
            'labels' => ['status' => $this->scalar($r->status)],
            'value'  => (int) $r->c,
        ]));

        // Invoices total / paid
        $this->addGauge($lines, 'koi_invoices_total', 'Total invoices',
            (int) Invoice::query()->count(),
        );
        $this->addGauge($lines, 'koi_invoices_paid_total', 'Total paid invoices',
            (int) Invoice::query()->where('status', 'paid')->count(),
        );
        $this->addGauge($lines, 'koi_invoices_paid_amount_idr', 'Paid invoice gross amount (IDR)',
            (float) Invoice::query()->where('status', 'paid')->sum('total'),
        );

        // Payments today
        $today = now()->startOfDay();
        $this->addGauge($lines, 'koi_payments_today_total', 'Successful payments today',
            (int) Payment::query()->where('status', 'success')->where('paid_at', '>=', $today)->count(),
        );
        $this->addGauge($lines, 'koi_payments_today_amount_idr', 'Successful payment amount today (IDR)',
            (float) Payment::query()->where('status', 'success')->where('paid_at', '>=', $today)->sum('amount'),
        );

        // Scoring activity (last hour)
        $lastHour = now()->subHour();
        $this->addGauge($lines, 'koi_scores_recent_total', 'Scores recorded in the last hour',
            (int) Score::query()->where('scored_at', '>=', $lastHour)->count(),
        );

        // DB connectivity probe
        try {
            DB::connection()->select('SELECT 1');
            $this->addGauge($lines, 'koi_db_up', 'Database connectivity (1=up,0=down)', 1);
        } catch (\Throwable) {
            $this->addGauge($lines, 'koi_db_up', 'Database connectivity (1=up,0=down)', 0);
        }

        return implode("\n", $lines)."\n";
    }

    protected function addInfo(array &$lines, string $name, string $help, array $labels): void
    {
        $lines[] = "# HELP {$name} {$help}";
        $lines[] = "# TYPE {$name} gauge";
        $lines[] = $name.$this->formatLabels($labels).' 1';
    }

    protected function addGauge(array &$lines, string $name, string $help, int|float $value): void
    {
        $lines[] = "# HELP {$name} {$help}";
        $lines[] = "# TYPE {$name} gauge";
        $lines[] = $name.' '.$this->formatValue($value);
    }

    protected function addGaugeFamily(array &$lines, string $name, string $help, iterable $series): void
    {
        $lines[] = "# HELP {$name} {$help}";
        $lines[] = "# TYPE {$name} gauge";
        foreach ($series as $row) {
            $lines[] = $name.$this->formatLabels($row['labels']).' '.$this->formatValue($row['value']);
        }
    }

    protected function formatLabels(array $labels): string
    {
        if (! $labels) {
            return '';
        }
        $parts = [];
        foreach ($labels as $k => $v) {
            $escaped = str_replace(['\\', "\n", '"'], ['\\\\', '\\n', '\\"'], (string) $v);
            $parts[] = $k.'="'.$escaped.'"';
        }
        return '{'.implode(',', $parts).'}';
    }

    protected function formatValue(int|float $value): string
    {
        if (is_float($value)) {
            return rtrim(rtrim(sprintf('%.4f', $value), '0'), '.');
        }
        return (string) $value;
    }

    protected function scalar(mixed $v): string
    {
        return is_object($v) && method_exists($v, 'value') ? (string) $v->value : (string) $v;
    }
}
