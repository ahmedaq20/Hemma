<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Database\Eloquent\Model;

class ActivityLogService
{
    private const SENSITIVE_KEYS = [
        'api_token',
        'authorization',
        'current_password',
        'password',
        'password_confirmation',
        'remember_token',
        'secret',
        'token',
    ];

    private const MASK = '[محجوب]';

    public function log(string $action, ?Model $model = null, ?array $oldValues = null, ?array $newValues = null): void
    {
        ActivityLog::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'model_type' => $model ? $model::class : 'system',
            'model_id' => $model?->getKey(),
            'old_values' => $this->maskSensitiveValues($oldValues),
            'new_values' => $this->maskSensitiveValues($newValues),
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    private function maskSensitiveValues(?array $values): ?array
    {
        if ($values === null) {
            return null;
        }

        foreach ($values as $key => $value) {
            if (is_string($key) && in_array(strtolower($key), self::SENSITIVE_KEYS, true)) {
                $values[$key] = self::MASK;
                continue;
            }

            if (is_array($value)) {
                $values[$key] = $this->maskSensitiveValues($value);
            }
        }

        return $values;
    }
}
