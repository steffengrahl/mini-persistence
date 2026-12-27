<?php

declare(strict_types=1);

namespace MiniPersistence\Tests;

use MiniPersistence\BaseRepository;
use MiniPersistence\IdentifierQuoter;
use PDO;

final class TestRepository extends BaseRepository
{
    public function __construct(PDO $pdo, ?IdentifierQuoter $identifierQuoter = null)
    {
        parent::__construct($pdo, TestEntity::class, $identifierQuoter);
        $this->tableName = 'entities';
    }

    public function useTableName(string $tableName): void
    {
        $this->tableName = $tableName;
    }

    public function usePrimaryKey(string $primaryKey): void
    {
        $this->primaryKey = $primaryKey;
    }
}
