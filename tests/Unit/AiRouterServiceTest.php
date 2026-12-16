<?php

namespace Tests\Unit;

use App\Services\Ai\AiRouterService;
use Tests\TestCase;

class AiRouterServiceTest extends TestCase
{
    public function test_it_routes_simple_queries_to_tier1_lite(): void
    {
        $router = new AiRouterService();

        $this->assertSame(
            AiRouterService::TIER_LITE,
            $router->classifyTier('Jadwal mengajar saya hari ini', [])
        );
    }

    public function test_it_routes_analytical_intents_and_complex_queries_to_tier2_standard(): void
    {
        $router = new AiRouterService();

        $this->assertSame(
            AiRouterService::TIER_STANDARD,
            $router->classifyTier('Bandingkan performa jurusan AKL vs TMI', ['compare_majors'])
        );

        $this->assertSame(
            AiRouterService::TIER_STANDARD,
            $router->classifyTier('Bagaimana strategi menaikkan nilai rapor semester ini?', [])
        );
    }
}
