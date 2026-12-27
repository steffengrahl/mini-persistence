<?php

declare(strict_types=1);

namespace MiniPersistence\Tests;

use PHPUnit\Framework\TestCase;

final class EntityTraitTest extends TestCase
{
    public function testIdIsNullUntilSet(): void
    {
        $entity = new TestEntity();

        self::assertNull($entity->getId());

        $entity->setId(42);

        self::assertSame(42, $entity->getId());
    }
}
