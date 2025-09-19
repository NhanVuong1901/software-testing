<?php

use PHPUnit\Framework\TestCase;

require_once __DIR__ . '/../src/Calculator.php';

class CalculatorTest extends TestCase
{

    public function testAdd()
    {
        $calc = new Calculator();
        $this->assertEquals(4, $calc->add(2, 2));
        $this->assertEquals(4, $calc->add(-6, 10));
        $this->assertEquals(10, $calc->add(5, 5));
        $this->assertEquals(4, $calc->add(2, '2'));
        $this->assertEquals(0, $calc->add(2, 'abc'));
        $this->assertEquals(1000000000, $calc->add(999999999, 1));
        $this->assertEquals(4, $calc->add(4, 0));
        $this->assertEquals(0, $calc->add(-10, 10));
        $this->assertEquals(1, $calc->add(-1, 2));
        $this->assertEquals(1912, $calc->add(1910, 2));
    }

    public function testSubtract()
    {
        $calc = new Calculator();
        $this->assertEquals(0, $calc->subtract(2, 2));
        $this->assertEquals(0, $calc->subtract(2, 'abc'));
        $this->assertEquals(0, $calc->subtract(2, '2'));
        $this->assertEquals(-1, $calc->subtract(-2, -1));
        $this->assertEquals(1000, $calc->subtract(2000, 1000));
        $this->assertEquals(0, $calc->subtract(2, 2));
        $this->assertEquals(20, $calc->subtract(40, 20));
        $this->assertEquals(0, $calc->subtract(null, 2));
        $this->assertEquals(0, $calc->subtract(2, 2));
        $this->assertEquals(0, $calc->subtract(2, 2));
    }

    public function testMultiply()
    {
        $calc = new Calculator();
        $this->assertEquals(4, $calc->multiply(2, 2));
        $this->assertEquals(-20, $calc->multiply(-4, 5));
        $this->assertEquals(0, $calc->multiply(0, 100));
        $this->assertEquals(0, $calc->multiply(100, 0));
        $this->assertEquals(1, $calc->multiply(1, 1));
        $this->assertEquals(1000000, $calc->multiply(1000, 1000));
        $this->assertEquals(-15, $calc->multiply(-3, 5));
        $this->assertEquals(15, $calc->multiply(-3, -5));
        $this->assertEquals(2.5, $calc->multiply(5, 0.5));
        $this->assertEquals(0, $calc->multiply(0, 0));
    }

    public function testDivide()
    {
        $calc = new Calculator();
        $this->assertEquals(1, $calc->divide(2, 2));
        $this->assertEquals(-2, $calc->divide(-4, 2));
        $this->assertEquals(0, $calc->divide(0, 5));
        $this->assertEquals(null, $calc->divide(5, 0));
        $this->assertEquals(2.5, $calc->divide(5, 2));
        $this->assertEquals(-2.5, $calc->divide(-5, 2));
        $this->assertEquals(2.5, $calc->divide(-5, -2));
        $this->assertEquals(0.4, $calc->divide(2, 5));
        $this->assertEquals(1000, $calc->divide(1000000, 1000));
        $this->assertEquals(0, $calc->divide(0, 1));
    }

    public function testSquare()
    {
        $calc = new Calculator();
        $this->assertEquals(4, $calc->square(2));
        $this->assertEquals(9, $calc->square(-3));
        $this->assertEquals(0, $calc->square(0));
        $this->assertEquals(1, $calc->square(1));
        $this->assertEquals(1000000, $calc->square(1000));
        $this->assertEquals(2.25, $calc->square(1.5));
        $this->assertEquals(0, $calc->square('abc'));
        $this->assertEquals(0, $calc->square(null));
        $this->assertEquals(16, $calc->square(4));
        $this->assertEquals(121, $calc->square(-11));
    }

    public function testSquareRoot()
    {
        $calc = new Calculator();
        $this->assertEquals(2, $calc->squareRoot(4));
        $this->assertEquals(3, $calc->squareRoot(9));
        $this->assertEquals(0, $calc->squareRoot(0));
        $this->assertEquals(1, $calc->squareRoot(1));
        $this->assertEquals(10, $calc->squareRoot(100));
        $this->assertEquals(1.5, $calc->squareRoot(2.25));
        $this->assertEquals(null, $calc->squareRoot(-4));
        $this->assertEquals(0, $calc->squareRoot('abc'));
        $this->assertEquals(0, $calc->squareRoot(null));
        $this->assertEquals(5, $calc->squareRoot(25));
        $this->assertEquals(7, $calc->squareRoot(49));
    }
}
