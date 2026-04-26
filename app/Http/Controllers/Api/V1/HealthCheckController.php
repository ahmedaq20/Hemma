<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Throwable;

class HealthCheckController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $checks = [
            'database' => $this->checkDatabase(),
            'cache'    => $this->checkCache(),
        ];

        $healthy = collect($checks)->every(fn ($c) => $c['status'] === 'ok');

        return response()->json([
            'success'   => $healthy,
            'status'    => $healthy ? 'healthy' : 'degraded',
            'version'   => config('app.version', '2.0.0'),
            'timestamp' => now()->toIso8601String(),
            'checks'    => $checks,
        ], $healthy ? 200 : 503);
    }

    private function checkDatabase(): array
    {
        try {
            DB::selectOne('SELECT 1');

            return ['status' => 'ok', 'message' => 'قاعدة البيانات تعمل بشكل طبيعي.'];
        } catch (Throwable) {
            return ['status' => 'fail', 'message' => 'تعذّر الاتصال بقاعدة البيانات.'];
        }
    }

    private function checkCache(): array
    {
        try {
            Cache::put('__health_probe__', true, 5);
            Cache::forget('__health_probe__');

            return ['status' => 'ok', 'message' => 'نظام التخزين المؤقت يعمل بشكل طبيعي.'];
        } catch (Throwable) {
            return ['status' => 'fail', 'message' => 'تعذّر الوصول إلى نظام التخزين المؤقت.'];
        }
    }
}
