<?php // lint >= 8.0

declare(strict_types = 1);

namespace Bug12865;

class HelloWorld
{
	public function sayHello(float $subtotal, float $totalPrice): void
	{
		try {
            $unitPriceAfterDiscount = $subtotal / $totalPrice;
        } catch (\DivisionByZeroError) {
            $unitPriceAfterDiscount = 0;
        }
	}

	/**
	 * @param float<0.1, 0.9> $belowOne
	 * @param float<1, 10> $fromOne
	 * @param int|float $number
	 */
	public function ranges(float $belowOne, float $fromOne, $number): void
	{
		try {
			echo 99 / $belowOne;
		} catch (\DivisionByZeroError) {
		}
		try {
			// 99 % 0
			echo 99 % $belowOne;
		} catch (\DivisionByZeroError) {
		}
		try {
			echo 99 / $fromOne;
		} catch (\DivisionByZeroError) {
		}
		try {
			echo 99 % $fromOne;
		} catch (\DivisionByZeroError) {
		}
		if ($number === 0) {
			return;
		}
		try {
			echo 99 / $number;
		} catch (\DivisionByZeroError) {
		}
		if ($number === 0.0) {
			return;
		}
		try {
			echo 99 / $number;
		} catch (\DivisionByZeroError) {
		}
	}
}
