<?php

namespace Tests\Unit;

use App\Services\Ai\AiDocumentService;
use App\Services\Ai\AiRouterService;
use Tests\TestCase;

class AiDocumentServiceTest extends TestCase
{
    public function test_it_decodes_json_with_markdown_fences(): void
    {
        $service = new AiDocumentService(new AiRouterService());
        $ref = new \ReflectionMethod($service, 'decodeJsonReply');
        $ref->setAccessible(true);

        $decoded = $ref->invoke($service, "```json\n{\"tingkat_lomba\":\"Provinsi/Kota\",\"peringkat_juara\":\"Juara 1\"}\n```");

        $this->assertSame([
            'tingkat_lomba' => 'Provinsi/Kota',
            'peringkat_juara' => 'Juara 1',
        ], $decoded);
    }

    public function test_it_builds_local_rapor_narrative_fallback(): void
    {
        $service = new AiDocumentService(new AiRouterService());
        $ref = new \ReflectionMethod($service, 'buildLocalRaporNarrative');
        $ref->setAccessible(true);

        $text = $ref->invoke($service, 'Budi', [
            'rata_rata_akademik' => 88.5,
            'jumlah_alpa' => 0,
            'mapel_remedial' => 0,
            'total_prestasi' => 2,
        ]);

        $this->assertStringContainsString('Budi', $text);
        $this->assertStringContainsString('88.5', $text);
        $this->assertStringContainsString('2 catatan prestasi', $text);
    }
}
