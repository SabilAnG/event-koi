<?php

namespace App\Http\Controllers;

use App\Services\Metrics\PrometheusExporter;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MetricsController extends Controller
{
    public function __invoke(Request $request, PrometheusExporter $exporter): Response
    {
        $expected = (string) config('koi.metrics.token');
        if ($expected !== '') {
            $token = $request->bearerToken() ?: $request->query('token');
            abort_unless(hash_equals($expected, (string) $token), 403);
        }

        return response($exporter->render(), 200, [
            'Content-Type' => 'text/plain; version=0.0.4; charset=utf-8',
            'Cache-Control'=> 'no-cache, no-store, must-revalidate',
        ]);
    }
}
