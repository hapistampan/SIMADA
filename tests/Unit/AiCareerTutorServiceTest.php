<?php

namespace Tests\Unit;

use App\Services\Ai\AiCareerTutorService;
use App\Services\Ai\AiRouterService;
use Tests\TestCase;

class AiCareerTutorServiceTest extends TestCase
{
    public function test_it_filters_vocational_subjects_by_major(): void
    {
        $service = new AiCareerTutorService(new AiRouterService());
        $ref = new \ReflectionMethod($service, 'isSubjectRelevantToMajor');
        $ref->setAccessible(true);

        $this->assertTrue($ref->invoke($service, 'Praktikum Akuntansi Perusahaan Dagang', 'AKL'));
        $this->assertFalse($ref->invoke($service, 'Teknik Pemesinan CNC', 'AKL'));

        $this->assertTrue($ref->invoke($service, 'Teknik Pemesinan CNC', 'TMI'));
        $this->assertFalse($ref->invoke($service, 'Administrasi Pajak', 'TMI'));

        $this->assertTrue($ref->invoke($service, 'Matematika', 'AKL'));
        $this->assertTrue($ref->invoke($service, 'Matematika', 'TMI'));
    }

    public function test_it_builds_valid_local_ukk_quizzes_for_akl_and_tmi(): void
    {
        $service = new AiCareerTutorService(new AiRouterService());
        $ref = new \ReflectionMethod($service, 'buildLocalQuizFallback');
        $ref->setAccessible(true);

        foreach (['AKL' => 'Akuntansi Keuangan', 'TMI' => 'Teknik Pemesinan CNC'] as $jur => $subj) {
            $quiz = $ref->invoke($service, $subj, $jur, 72.5);
            $this->assertSame($subj, $quiz['subject_name']);
            $this->assertCount(3, $quiz['questions']);
            foreach ($quiz['questions'] as $q) {
                $this->assertArrayHasKey($q['answer'], $q['options']);
            }
        }
    }
}
