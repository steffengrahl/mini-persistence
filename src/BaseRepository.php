<?php

declare(strict_types = 1);

namespace MiniPersistence;

use PDO;

class BaseRepository {
    protected string $tableName = '';
    protected string $primaryKey = 'id';

    public function __construct(
        private readonly PDO $pdo,
        private readonly string $className
    ) {}

    public function find(int $id): ?EntityInterface
    {
        $query = <<<SQL
        SELECT * FROM ' . $this->tableName . ' WHERE ' . $this->primaryKey . ' = :id;
        SQL;
        $statement = $this->pdo->prepare($query);
        $statement->execute(['id' => $id]);
        $statement->setFetchMode(PDO::FETCH_CLASS, $this->className);

        return $statement->fetch();
    }

    public function findOneBy(array $criteria): ?EntityInterface
    {
        $whereClause = '';
        foreach ($criteria as $key => $value) {
            $whereClause .= $key . ' = :' . $key . ' AND ';
        }
        $whereClause = rtrim($whereClause, ' AND ');

        $query = <<<SQL
        SELECT * FROM ' . $this->tableName . ' WHERE ' . $whereClause . ' LIMIT 1;
        SQL;
        $statement = $this->pdo->prepare($query);
        $statement->execute($criteria);
        $statement->setFetchMode(PDO::FETCH_CLASS, $this->className);

        return $statement->fetch();
    }
}
