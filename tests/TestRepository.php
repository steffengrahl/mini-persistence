<?php

declare(strict_types=1);

namespace MiniPersistence\Tests;

use MiniPersistence\BaseRepository;
use MiniPersistence\EntityInterface;
use MiniPersistence\IdentifierQuoter;
use PDO;

final class TestRepository extends BaseRepository
{
    public ?EntityInterface $insertedEntity = null;

    public ?EntityInterface $updatedEntity = null;

    public function __construct(PDO $pdo, ?IdentifierQuoter $identifierQuoter = null)
    {
        parent::__construct($pdo, TestEntity::class, $identifierQuoter);
        $this->tableName = 'entities';
    }

    protected function insert(EntityInterface $entity): void
    {
        $this->insertedEntity = $entity;
    }

    protected function update(EntityInterface $entity): void
    {
        $this->updatedEntity = $entity;
    }

    public function useTableName(string $tableName): void
    {
        $this->tableName = $tableName;
    }
}
