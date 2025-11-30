<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\EnergyManagement\ValueObject;

use App\Domain\EnergyManagement\Exception\InvalidTimeSlotHourException;
use App\Domain\EnergyManagement\ValueObject\TimeSlot;
use PHPUnit\Framework\TestCase;

final class TimeSlotTest extends TestCase
{
    public function testCanGenerateNewTimeSlot(): void
    {
        $timeSlot = TimeSlot::fromHour(5);

        $this->assertEquals(5, $timeSlot->value());
    }

    public function testThrowsExceptionForInvalidHourBelowRange(): void
    {
        $this->expectException(InvalidTimeSlotHourException::class);
        $this->expectExceptionMessage('Time slot hour must be between 0 and 23, -1 given.');

        TimeSlot::fromHour(-1);
    }

    public function testThrowsExceptionForInvalidHourAboveRange(): void
    {
        $this->expectException(InvalidTimeSlotHourException::class);
        $this->expectExceptionMessage('Time slot hour must be between 0 and 23, 24 given.');

        TimeSlot::fromHour(24);
    }

    public function testTimeSlotPeriodChecks(): void
    {
        $morningSlot = TimeSlot::fromHour(8);
        $this->assertTrue($morningSlot->isMorning());
        $this->assertFalse($morningSlot->isAfterNoon());
        $this->assertFalse($morningSlot->isEvening());
        $this->assertFalse($morningSlot->isNight());

        $afternoonSlot = TimeSlot::fromHour(14);
        $this->assertFalse($afternoonSlot->isMorning());
        $this->assertTrue($afternoonSlot->isAfterNoon());
        $this->assertFalse($afternoonSlot->isEvening());
        $this->assertFalse($afternoonSlot->isNight());

        $eveningSlot = TimeSlot::fromHour(19);
        $this->assertFalse($eveningSlot->isMorning());
        $this->assertFalse($eveningSlot->isAfterNoon());
        $this->assertTrue($eveningSlot->isEvening());
        $this->assertFalse($eveningSlot->isNight());

        $nightSlot = TimeSlot::fromHour(3);
        $this->assertFalse($nightSlot->isMorning());
        $this->assertFalse($nightSlot->isAfterNoon());
        $this->assertFalse($nightSlot->isEvening());
        $this->assertTrue($nightSlot->isNight());
    }
}
