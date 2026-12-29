<?php

declare(strict_types=1);

namespace MiniPersistence;

use PDO;
use PDOStatement;
use InvalidArgumentException;
use RuntimeException;

abstract class BaseRepository
{
    protected string $tableName = '';

    private readonly IdentifierQuoter $identifierQuoter;

    public function __construct(
        private readonly PDO $pdo,
        private readonly string $className,
        ?IdentifierQuoter $identifierQuoter = null
    ) {
        if (!class_exists($this->className) || !is_subclass_of($this->className, EntityInterface::class)) {
            throw new InvalidArgumentException('The entity class must implement EntityInterface.');
        }

        $this->identifierQuoter = $identifierQuoter ?? match ($this->pdo->getAttribute(PDO::ATTR_DRIVER_NAME)) {
            'mysql' => new MySqlIdentifierQuoter(),
            default => new StandardIdentifierQuoter(),
        };
    }

    public function save(EntityInterface $entity): void
    {
        if ($entity->getId() === null) {
            $this->insert($entity);

            return;
        }

        $this->update($entity);
    }

    abstract protected function insert(EntityInterface $entity): void;

    abstract protected function update(EntityInterface $entity): void;

    public function find(int $id): ?EntityInterface
    {
        $tableName = $this->quoteIdentifier($this->tableName, 'Table name');
        $primaryKey = $this->quoteIdentifier('id', 'Primary key');

        $query = "SELECT * FROM {$tableName} WHERE {$primaryKey} = :id;";
        $statement = $this->prepareStatement($query);
        $this->configureFetchMode($statement);
        $this->executeStatement($statement, ['id' => $id]);
        $result = $statement->fetch();
        $this->assertStatementHasNoError($statement, 'fetch');

        if ($result === false) {
            return null;
        }

        if (!$result instanceof EntityInterface) {
            throw new RuntimeException('The database returned a value that is not an entity.');
        }

        return $result;
    }

    /**
     * @param array<array-key, mixed> $criteria
     */
    public function findOneBy(array $criteria): ?EntityInterface
    {
        $result = $this->findBy(criteria: $criteria, limit: 1);

        return $result[0] ?? null;
    }

    /**
     * @param array<array-key, mixed> $criteria
     * @param array<string, string> $orderBy
     * @return list<EntityInterface>
     */
    public function findBy(
        array $criteria,
        array $orderBy = [],
        ?int $limit = null,
        ?int $offset = null
    ): array {
        $tableName = $this->quoteIdentifier($this->tableName, 'Table name');

        if ($limit !== null && $limit < 0) {
            throw new InvalidArgumentException('Limit must be zero or greater.');
        }

        if ($offset !== null && $offset < 0) {
            throw new InvalidArgumentException('Offset must be zero or greater.');
        }

        if ($offset !== null && $limit === null) {
            throw new InvalidArgumentException('Offset cannot be used without a limit.');
        }

        [$whereClause, $parameters] = $this->getWhereClause($criteria);
        if ($whereClause !== '') {
            $whereClause = 'WHERE ' . $whereClause;
        }
        $orderByClause = $this->getOrderByClause($orderBy);
        $limitClause = $this->getLimitClause($limit);
        $offsetClause = $this->getOffsetClause($offset);

        $query = <<<SQL
        SELECT *
        FROM {$tableName}
        {$whereClause}
        {$orderByClause}
        {$limitClause}
        {$offsetClause}
        ;
        SQL;
        $statement = $this->prepareStatement($query);
        $this->configureFetchMode($statement);
        $this->executeStatement($statement, $parameters);

        $results = [];
        $fetchedResults = $statement->fetchAll();
        $this->assertStatementHasNoError($statement, 'fetch');

        foreach ($fetchedResults as $result) {
            if (!$result instanceof EntityInterface) {
                throw new RuntimeException('The database returned a value that is not an entity.');
            }

            $results[] = $result;
        }

        return $results;
    }

    private function getOffsetClause(?int $offset): string
    {
        return $offset !== null ? 'OFFSET ' . $offset : '';
    }

    /**
     * @param array<array-key, mixed> $criteria
     * @return array{string, array<string, scalar>}
     */
    private function getWhereClause(array $criteria): array
    {
        if ($criteria === []) {
            return ['', []];
        }

        $conditions = [];
        $parameters = [];
        $reservedParameterNames = [];
        foreach (array_keys($criteria) as $key) {
            if (is_string($key)) {
                $reservedParameterNames[$key] = true;
            }
        }

        $generatedParameterIndex = 0;
        foreach ($criteria as $key => $value) {
            if (!is_string($key)) {
                throw new InvalidArgumentException('Criteria keys must be column names.');
            }

            $quotedKey = $this->quoteIdentifier($key, 'Criteria column');

            if ($value === null) {
                $conditions[] = $quotedKey . ' IS NULL';
                continue;
            }

            if (!is_scalar($value)) {
                throw new InvalidArgumentException('Criteria values must be scalar or null.');
            }

            $parameterName = $key;
            if (str_contains($key, '-')) {
                do {
                    $parameterName = '__criteria_' . $generatedParameterIndex++;
                } while (isset($reservedParameterNames[$parameterName]) || isset($parameters[$parameterName]));
            }

            $conditions[] = $quotedKey . ' = :' . $parameterName;
            $parameters[$parameterName] = $value;
        }

        return [implode(' AND ', $conditions), $parameters];
    }

    /**
     * @param array<array-key, mixed> $orderBy
     */
    protected function getOrderByClause(array $orderBy): string
    {
        if ($orderBy === []) {
            return '';
        }

        $orderings = [];
        foreach ($orderBy as $column => $direction) {
            if (!is_string($column) || !is_string($direction)) {
                throw new InvalidArgumentException(
                    'Ordering must be a map of column names to string directions.'
                );
            }

            $quotedColumn = $this->quoteIdentifier($column, 'Ordering column');
            $normalizedDirection = OrderDirection::from($direction);
            $orderings[] = $quotedColumn . (
                $normalizedDirection !== OrderDirection::NONE ? ' ' . $normalizedDirection : ''
            );
        }

        return 'ORDER BY ' . implode(', ', $orderings);
    }

    private function getLimitClause(?int $limit): string
    {
        return $limit !== null ? 'LIMIT ' . $limit : '';
    }

    private function assertIdentifier(string $identifier, string $name): void
    {
        if (preg_match('/\A[A-Za-z_][A-Za-z0-9_-]*\z/', $identifier) !== 1) {
            throw new InvalidArgumentException($name . ' must be a simple SQL identifier.');
        }
    }

    private function quoteIdentifier(string $identifier, string $name): string
    {
        $this->assertIdentifier($identifier, $name);

        return $this->identifierQuoter->quoteIdentifier($identifier);
    }

    private function prepareStatement(string $query): PDOStatement
    {
        $statement = $this->pdo->prepare($query);
        if (!$statement instanceof PDOStatement) {
            throw new RuntimeException('Failed to prepare database query.');
        }

        return $statement;
    }

    private function configureFetchMode(PDOStatement $statement): void
    {
        if (!$statement->setFetchMode(PDO::FETCH_CLASS, $this->className)) {
            throw new RuntimeException('Failed to configure database result fetching.');
        }
    }

    /**
     * @param array<string, scalar> $parameters
     */
    private function executeStatement(PDOStatement $statement, array $parameters): void
    {
        if (!$statement->execute($parameters)) {
            throw new RuntimeException('Failed to execute database query.');
        }
    }

    private function assertStatementHasNoError(PDOStatement $statement, string $operation): void
    {
        $errorCode = $statement->errorCode();
        if ($errorCode !== null && $errorCode !== '00000') {
            throw new RuntimeException(
                'Failed to ' . $operation . ' database results (SQLSTATE ' . $errorCode . ').'
            );
        }
    }
}
