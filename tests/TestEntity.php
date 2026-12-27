<?php

declare(strict_types=1);

namespace MiniPersistence\Tests;

use MiniPersistence\EntityInterface;
use MiniPersistence\EntityTrait;

#[\AllowDynamicProperties]
final class TestEntity implements EntityInterface
{
    use EntityTrait;

    public ?string $name = null;

    public function __construct(?int $id = null)
    {
        if ($id !== null) {
            $this->setId($id);
        }
    }
}
