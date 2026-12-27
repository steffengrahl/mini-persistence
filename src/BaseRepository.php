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
        $result = $this->findBy(criteria: $criteria, limit: 1);

        return $result instanceof EntityInterface ? $result : null;
    }

    public function findBy(
        array $criteria,
        array $orderBy = [],
        ?int $limit = null,
        ?int $offset = null
    ): EntityInterface|array|null {
        $whereClause = $this->getWhereClause($criteria);
        if ($whereClause !== '') {
            $whereClause = 'WHERE ' . $whereClause;
        }
        $orderByClause = $this->getOrderByClause($orderBy);
        $limitClause = $this->getLimitClause($limit);
        $offsetClause = $this->getOffsetClause($offset);

        $query = <<<SQL
        SELECT *
        FROM {$this->tableName}
        {$whereClause}
        {$orderByClause}
        {$limitClause}
        {$offsetClause}
        ;
        SQL;
        $statement = $this->pdo->prepare($query);
        $statement->execute($criteria);
        $statement->setFetchMode(PDO::FETCH_CLASS, $this->className);

        $results = $statement->fetchAll();

        return match (count($results)) {
            0 => null,
            1 => $results[0],
            default => $results,
        };
    }

    private function getOffsetClause(?int $offset): string
    {
        return $offset ? 'OFFSET ' . $offset : '';
    }

    private function getWhereClause(array $criteria): string
    {
        if ($criteria === []) {
            return '';
        }

        $whereClause = '';
        foreach ($criteria as $key => $value) {
            $whereClause .= $key . ' = :' . $key . ' AND ';
        }

        return rtrim($whereClause, ' AND ');
    }

    protected function getOrderByClause(array $orderBy): string
    {
        if ($orderBy === []) {
            return '';
        }

        return 'ORDER BY ' . implode(', ', $orderBy);
    }

    private function getLimitClause(?int $limit): string
    {
        return $limit ? 'LIMIT ' . $limit : '';
    }

}
