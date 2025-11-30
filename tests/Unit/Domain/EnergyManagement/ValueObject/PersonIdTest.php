<?php

declare(strict_types=1);

namespace App\Tests\Unit\Domain\EnergyManagement\ValueObject;

use App\Domain\EnergyManagement\Exception\InvalidPersonIdException;
use App\Domain\EnergyManagement\ValueObject\PersonId;
use PHPUnit\Framework\TestCase;

final class PersonIdTest extends TestCase
{
    public function testCanGenerateNewPersonId(): void
    {
        $personId = PersonId::generate();

        $this->assertNotEmpty($personId->toString());

    }

    public function testGeneratedIdsAreUnique(): void
    {
        $id1 = PersonId::generate();
        $id2 = PersonId::generate();

        $this->assertFalse($id1->equals($id2));
    }
    public function testCanCreateFromValidUuid(): void
    {
        $uuid = '550e8400-e29b-41d4-a716-446655440000';
        $personId = PersonId::fromString($uuid);

        $this->assertEquals($uuid, $personId->toString());
    }

    public function testThrowsExceptionForInvalidUuid(): void
    {
        $this->expectException(InvalidPersonIdException::class);
        $this->expectExceptionMessage('Invalid PersonId format');

        PersonId::fromString('not-a-valid-uuid');
    }
    public function testThrowsExceptionForEmptyString(): void
    {
        $this->expectException(InvalidPersonIdException::class);

        PersonId::fromString('');

    }

    public function testThrowsExceptionForWhitespaceOnly(): void
    {
        $this->expectException(InvalidPersonIdException::class);

        PersonId::fromString('   ');
    }
}
