<?php

namespace Tests\Unit;

use App\Models\WasteSubmission;
use App\Services\PointCalculatorService;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class PointCalculatorServiceTest extends TestCase
{
    private PointCalculatorService $calculator;

    protected function setUp(): void
    {
        parent::setUp();
        $this->calculator = new PointCalculatorService();
    }

    public function test_calculates_botol_points_per_pcs_by_grade(): void
    {
        $gradeExpectations = [
            'A' => 150, // 10 pcs * 10 * 1.5
            'B' => 120, // 10 pcs * 10 * 1.2
            'C' => 100, // 10 pcs * 10 * 1.0
            'D' => 50,  // 10 pcs * 10 * 0.5
        ];

        foreach ($gradeExpectations as $grade => $expectedPoints) {
            $submission = new WasteSubmission([
                'waste_type' => WasteSubmission::TYPE_BOTOL,
                'quantity' => 10,
                'grade' => $grade,
            ]);

            $this->assertSame($expectedPoints, $this->calculator->calculate($submission));
        }
    }

    public function test_calculates_kaleng_points_per_500_grams_by_grade(): void
    {
        $cases = [
            ['grams' => 500, 'grade' => 'A', 'expected' => 75],   // 1 * 50 * 1.5
            ['grams' => 1250, 'grade' => 'B', 'expected' => 120], // 2 * 50 * 1.2
            ['grams' => 1500, 'grade' => 'C', 'expected' => 150], // 3 * 50 * 1.0
            ['grams' => 1000, 'grade' => 'D', 'expected' => 50],  // 2 * 50 * 0.5
            ['grams' => 499, 'grade' => 'A', 'expected' => 0],    // < 500g = 0 units
        ];

        foreach ($cases as $case) {
            $submission = new WasteSubmission([
                'waste_type' => WasteSubmission::TYPE_KALENG,
                'weight_grams' => $case['grams'],
                'grade' => $case['grade'],
            ]);

            $this->assertSame($case['expected'], $this->calculator->calculate($submission));
        }
    }

    public function test_throws_exception_for_unknown_waste_type(): void
    {
        $submission = new WasteSubmission([
            'waste_type' => 'kertas',
            'quantity' => 5,
            'grade' => 'A',
        ]);

        $this->expectException(InvalidArgumentException::class);
        $this->calculator->calculate($submission);
    }
}
