<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\EnergyManagement\ValueObject;

use App\Domain\EnergyManagement\Exception\InvalidEnergyPointsException;
use App\Domain\EnergyManagement\ValueObject\EnergyPoints;
use PHPUnit\Framework\TestCase;

final class EnergyPointsTest extends TestCase
{
    public function testCanCreateValidEnergyPoints(): void
    {
        $energyPoints = EnergyPoints::fromInt(40);

        $this->assertEquals(40, $energyPoints->toInt());
    }

    public function testCanCreateZeroEnergyPoints(): void
    {
        $energyPoints = EnergyPoints::zero();

        $this->assertEquals(0, $energyPoints->toInt());
    }

    public function testCanCreateMaxEnergyPoints(): void
    {
        $energyPoints = EnergyPoints::max();

        $this->assertEquals(100, $energyPoints->toInt());
    }

    public function testCanAddEnergyPoints(): void
    {
        $energyPoints = EnergyPoints::zero();
        $otherPoints = EnergyPoints::fromInt(10);
        $sumResult = $otherPoints->add($energyPoints);

        $this->assertEquals(10, $sumResult->toInt());
    }

    public function testAddingThrowsExceptionWhenExceedingMax(): void
    {
        $this->expectException(InvalidEnergyPointsException::class);

        $energy = EnergyPoints::fromInt(80);
        $additional = EnergyPoints::fromInt(30);

        $energy->add($additional);
    }


    public function testThrowsExceptionForNegativePoints(): void
    {
        $this->expectException(InvalidEnergyPointsException::class);

        EnergyPoints::fromInt(-10);
    }

    public function testThrowsExceptionForPointsAboveMax(): void
    {
        $this->expectException(InvalidEnergyPointsException::class);

        EnergyPoints::fromInt(150);
    }

    public function testCanSubtractEnergyPoints(): void
    {
        $energy = EnergyPoints::fromInt(50);
        $cost = EnergyPoints::fromInt(20);

        $result = $energy->subtract($cost);

        $this->assertEquals(30, $result->toInt());
    }

    public function testSubtractingThrowsExceptionWhenBelowZero(): void
    {
        $this->expectException(InvalidEnergyPointsException::class);

        $energy = EnergyPoints::fromInt(20);
        $cost = EnergyPoints::fromInt(30);

        $energy->subtract($cost);
    }
}
