<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MetricsTest extends TestCase
{
    public function test_public_scrape_counts_database_queries_across_requests(): void
    {
        $before = $this->sqlCount();
        DB::select('SELECT 1');
        $this->assertSame($before + 1, $this->sqlCount());
        $this->assertSame($before + 1, $this->sqlCount());
    }

    private function sqlCount(): int
    {
        $metrics = $this->get('/metrics')->assertOk()
            ->assertSee('laravel_eloquent_sql_duration_seconds_sum')
            ->getContent();

        preg_match('/^laravel_eloquent_sql_duration_seconds_count (\d+)$/m', $metrics, $matches);
        $this->assertNotEmpty($matches);

        return (int) $matches[1];
    }
}
