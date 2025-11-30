<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\EnergyManagement\Entity;

use App\Domain\EnergyManagement\Entity\DailyEnergyBudget;
use App\Domain\EnergyManagement\Entity\PowerUp;
use App\Domain\EnergyManagement\Entity\Task;
use App\Domain\EnergyManagement\ValueObject\EnergyPoints;
use App\Domain\EnergyManagement\ValueObject\EnergyProfileType;
use App\Domain\EnergyManagement\ValueObject\TimeSlot;
use DateTimeImmutable;
use DomainException;
use PHPUnit\Framework\TestCase;

final class DailyEnergyBudgetTest extends TestCase
{
    public function testApplyPowerUpRestoresEnergyAndTracksUses(): void
    {
        $date = new DateTimeImmutable('2025-01-01');
        $total = EnergyPoints::fromInt(100);

        $budget = new DailyEnergyBudget($date, $total);

        $task = Task::create('Work', EnergyPoints::fromInt(50));
        $timeSlot = new TimeSlot(9);
        $budget->scheduleTask($task, $timeSlot, EnergyProfileType::BALANCED);

        $this->assertEquals(50, $budget->getRemainingEnergy()->toInt());

        $powerUp = PowerUp::create('Coffee', EnergyPoints::fromInt(20), 0.5, 2);

        $restored1 = $budget->applyPowerUp($powerUp);
        $this->assertEquals(20, $restored1->toInt());
        $this->assertEquals(70, $budget->getRemainingEnergy()->toInt());

        $restored2 = $budget->applyPowerUp($powerUp);
        $this->assertEquals(10, $restored2->toInt());
        $this->assertEquals(80, $budget->getRemainingEnergy()->toInt());

        $uses = $budget->getPowerUpUses();
        $this->assertCount(1, $uses);
        $this->assertEquals(2, array_values($uses)[0]);
    }

    public function testApplyPowerUpThrowsWhenMaxUsesExceeded(): void
    {
        $date = new DateTimeImmutable('2025-01-01');
        $total = EnergyPoints::fromInt(100);

        $budget = new DailyEnergyBudget($date, $total);

        $powerUp = PowerUp::create('Nap', EnergyPoints::fromInt(15), 0.5, 2);

        $budget->applyPowerUp($powerUp);
        $budget->applyPowerUp($powerUp);

        $this->expectException(DomainException::class);
        $budget->applyPowerUp($powerUp);
    }
}
