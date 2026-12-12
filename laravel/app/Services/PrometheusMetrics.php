<?php

namespace App\Services;

use RuntimeException;

class PrometheusMetrics
{
    public function observeSql(float $seconds): void
    {
        $this->withFile(LOCK_EX, function ($file) use ($seconds) {
            [$count, $sum] = $this->read($file);
            rewind($file);
            ftruncate($file, 0);
            fwrite($file, json_encode([$count + 1, $sum + $seconds], JSON_THROW_ON_ERROR));
            fflush($file);
        });
    }

    public function render(): string
    {
        [$count, $sum] = $this->withFile(LOCK_SH, fn ($file) => $this->read($file));

        return "# HELP laravel_eloquent_sql_duration_seconds SQL query time in seconds.\n"
            ."# TYPE laravel_eloquent_sql_duration_seconds summary\n"
            ."laravel_eloquent_sql_duration_seconds_count {$count}\n"
            ."laravel_eloquent_sql_duration_seconds_sum {$sum}\n";
    }

    private function read($file): array
    {
        return json_decode(stream_get_contents($file), true) ?? [0, 0.0];
    }

    private function withFile(int $lock, callable $callback): mixed
    {
        $file = fopen(storage_path('framework/sql-metrics.json'), 'c+');
        if ($file === false) {
            throw new RuntimeException('Unable to open the SQL metrics file.');
        }

        try {
            if (!flock($file, $lock)) {
                throw new RuntimeException('Unable to lock the SQL metrics file.');
            }
            return $callback($file);
        } finally {
            fclose($file);
        }
    }
}
