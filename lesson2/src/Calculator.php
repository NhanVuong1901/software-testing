<?php

class Calculator
{
    public function add($a, $b)
    {
        if (!is_numeric($a) || !is_numeric($b)) {
            return 0;
        }

        return $a + $b;
    }

    public function subtract($a, $b)
    {
        if (!is_numeric($a) || !is_numeric($b)) {
            return 0;
        }

        return $a - $b;
    }

    public function multiply($a, $b)
    {
        if (!is_numeric($a) || !is_numeric($b)) {
            return 0;
        }

        return $a * $b;
    }

    public function divide($a, $b)
    {
        if (!is_numeric($a) || !is_numeric($b)) {
            return 0;
        }

        if ($b == 0) {
            return null;
        }

        return $a / $b;
    }

    public function square($a)
    {
        if (!is_numeric($a)) {
            return 0;
        }

        return $a * $a;
    }

    public function squareRoot($a)
    {
        if (!is_numeric($a)) {
            return 0;
        }

        if ($a < 0) {
            return null;
        }

        return sqrt($a);
    }
}
