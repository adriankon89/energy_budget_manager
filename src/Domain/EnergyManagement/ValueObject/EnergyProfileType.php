<?php

declare(strict_types=1);

namespace App\Domain\EnergyManagement\ValueObject;

use InvalidArgumentException;

enum EnergyProfileType: string
{
    case MORNING_PERSON = 'morning_person';
    case NIGHT_OWL = 'night_owl';
    case BALANCED = 'balanced';

    public static function fromString(string $type): self
    {
        $instance = self::tryFrom($type);

        if ($instance === null) {
            throw new InvalidArgumentException(sprintf('Invalid energy profile: %s', $type));
        }

        return $instance;
    }

    public function getRestorationMultiplier(int $hour): float
    {
        if ($hour < 0 || $hour > 23) {
            throw new InvalidArgumentException('Hour must be between 0 and 23');
        }

        return match($this) {
            self::MORNING_PERSON => $this->getMorningPersonMultiplier($hour),
            self::NIGHT_OWL => $this->getNightOwlMultiplier($hour),
            self::BALANCED => 1.0,
        };
    }

    public function getConsumptionMultiplier(int $hour): float
    {
        if ($hour < 0 || $hour > 23) {
            throw new InvalidArgumentException('Hour must be between 0 and 23');
        }

        return match($this) {
            self::MORNING_PERSON => $this->getMorningPersonConsumption($hour),
            self::NIGHT_OWL => $this->getNightOwlConsumption($hour),
            self::BALANCED => 1.0,
        };
    }

    private function getMorningPersonMultiplier(int $hour): float
    {
        return match(true) {
            $hour >= 6 && $hour < 12 => 1.5,
            $hour >= 12 && $hour < 18 => 1.0,
            $hour >= 18 && $hour < 24 => 0.7,
            default => 0.5,
        };
    }

    private function getNightOwlMultiplier(int $hour): float
    {
        return match(true) {
            $hour >= 18 && $hour < 24 => 1.5,
            $hour >= 12 && $hour < 18 => 1.0,
            $hour >= 6 && $hour < 12 => 0.7,
            default => 0.8,
        };
    }

    private function getMorningPersonConsumption(int $hour): float
    {
        return match(true) {
            $hour >= 6 && $hour < 12 => 0.8,
            $hour >= 12 && $hour < 18 => 1.0,
            $hour >= 18 && $hour < 24 => 1.3,
            default => 1.5,
        };
    }

    private function getNightOwlConsumption(int $hour): float
    {
        return match(true) {
            $hour >= 18 && $hour < 24 => 0.8,
            $hour >= 12 && $hour < 18 => 1.0,
            $hour >= 6 && $hour < 12 => 1.3,
            default => 1.0,
        };
    }

    public function toString(): string
    {
        return $this->value;
    }
}
