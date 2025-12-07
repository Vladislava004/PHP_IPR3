<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/GeometryCalculator.php';

class GeometryCalculatorTest extends TestCase
{
    private GeometryCalculator $calculator;

    protected function setUp(): void
    {
        $this->calculator = new GeometryCalculator();
    }

    // -------- CIRCLE AREA TESTS --------

    public function testCalculateCircleAreaReturnsCorrectValue()
    {
        $result = $this->calculator->calculateCircleArea(2);
        $this->assertEquals(pi() * 4, $result);
    }

    public function testCalculateCircleAreaThrowsExceptionForNegativeRadius()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calculator->calculateCircleArea(-5);
    }

    public function testCalculateCircleAreaThrowsExceptionForNonNumericValue()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calculator->calculateCircleArea("abc");
    }

    // -------- RECTANGLE AREA TESTS --------

    public function testCalculateRectangleAreaReturnsCorrectValue()
    {
        $result = $this->calculator->calculateRectangleArea(3, 4);
        $this->assertEquals(12, $result);
    }

    public function testCalculateRectangleAreaThrowsExceptionForNegativeValues()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calculator->calculateRectangleArea(-3, 5);
    }

    public function testCalculateRectangleAreaThrowsExceptionForNonNumericValues()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->calculator->calculateRectangleArea("a", []);
    }
}
