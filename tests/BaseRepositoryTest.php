<?php

declare(strict_types=1);

namespace MiniPersistence\Tests;

use InvalidArgumentException;
use MiniPersistence\BaseRepository;
use MiniPersistence\EntityInterface;
use PDO;
use PDOException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class BaseRepositoryTest extends TestCase
{
    private PDO $pdo;

    protected function setUp(): void
    {
        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->pdo->exec(<<<'SQL'
            CREATE TABLE entities (
                id INTEGER PRIMARY KEY,
                name TEXT NOT NULL,
                deleted_at TEXT NULL,
                created_at INTEGER NOT NULL,
                "display-name" TEXT NOT NULL,
                "__criteria_0" TEXT NOT NULL,
                "sort-order" INTEGER NOT NULL
            )
            SQL);

        $statement = $this->pdo->prepare(<<<'SQL'
            INSERT INTO entities (
                id,
                name,
                deleted_at,
                created_at,
                "display-name",
                "__criteria_0",
                "sort-order"
            ) VALUES (
                :id,
                :name,
                :deleted_at,
                :created_at,
                :display_name,
                :criteria,
                :sort_order
            )
            SQL);

        $records = [
            [1, 'Ada', null, 100, 'Ada', 'reserved', 1],
            [2, 'Grace', '2024-01-01', 200, 'Shared', 'reserved', 2],
            [3, 'Linus', null, 150, 'Shared', 'reserved', 3],
        ];

        foreach ($records as [$id, $name, $deletedAt, $createdAt, $displayName, $criteria, $sortOrder]) {
            $statement->execute([
                'id' => $id,
                'name' => $name,
                'deleted_at' => $deletedAt,
                'created_at' => $createdAt,
                'display_name' => $displayName,
                'criteria' => $criteria,
                'sort_order' => $sortOrder,
            ]);
        }
    }

    public function testFindByReturnsNullWhenThereAreNoResults(): void
    {
        self::assertNull($this->repository()->findBy(['name' => 'Nobody']));
    }

    public function testFindByReturnsTheEntityWhenThereIsOneResult(): void
    {
        $entity = $this->repository()->findBy(['id' => 1]);

        self::assertInstanceOf(TestEntity::class, $entity);
        self::assertSame(1, $entity->getId());
        self::assertSame('Ada', $entity->name);
    }

    public function testFindByReturnsAnArrayWhenThereAreMultipleResults(): void
    {
        $entities = $this->repository()->findBy([], ['id' => 'ASC']);

        self::assertIsArray($entities);
        self::assertSame([1, 2, 3], $this->entityIds($entities));
    }

    public function testFindOneByReturnsAnEntityMatchingItsCriteria(): void
    {
        $entity = $this->repository()->findOneBy(['name' => 'Grace']);

        self::assertInstanceOf(TestEntity::class, $entity);
        self::assertSame(2, $entity->getId());
    }

    public function testFindByReturnsAllRowsWhenCriteriaAreEmpty(): void
    {
        $entities = $this->repository()->findBy([]);

        self::assertIsArray($entities);
        self::assertCount(3, $entities);
    }

    public function testFindByUsesCriteriaToSelectRows(): void
    {
        $entity = $this->repository()->findBy(['name' => 'Linus']);

        self::assertInstanceOf(TestEntity::class, $entity);
        self::assertSame(3, $entity->getId());
    }

    public function testFindReturnsNullWhenThereIsNoResult(): void
    {
        self::assertNull($this->repository()->find(42));
    }

    public function testFindReturnsTheEntityWhenThereIsAResult(): void
    {
        $entity = $this->repository()->find(2);

        self::assertInstanceOf(TestEntity::class, $entity);
        self::assertSame(2, $entity->getId());
    }

    public function testFindByMatchesNullCriteria(): void
    {
        $entities = $this->repository()->findBy(['deleted_at' => null], ['id' => 'ASC']);

        self::assertIsArray($entities);
        self::assertSame([1, 3], $this->entityIds($entities));
    }

    public function testFindBySupportsPositiveLimitAndOffset(): void
    {
        $entities = $this->repository()->findBy([], ['id' => 'ASC'], limit: 2, offset: 1);

        self::assertIsArray($entities);
        self::assertSame([2, 3], $this->entityIds($entities));
    }

    public function testFindBySupportsZeroLimitAndOffset(): void
    {
        self::assertNull($this->repository()->findBy([], ['created_at' => 'DESC'], limit: 0, offset: 0));
    }

    public function testFindByNormalizesOrderDirectionAndAllowsNoDirection(): void
    {
        $entities = $this->repository()->findBy([], ['created_at' => 'asc', 'id' => '']);

        self::assertIsArray($entities);
        self::assertSame([1, 3, 2], $this->entityIds($entities));
    }

    public function testFindByQuotesHyphenatedIdentifiersAndAvoidsParameterCollisions(): void
    {
        $entities = $this->repository()->findBy(
            ['display-name' => 'Shared', '__criteria_0' => 'reserved'],
            ['sort-order' => 'DESC']
        );

        self::assertIsArray($entities);
        self::assertSame([3, 2], $this->entityIds($entities));
    }

    public function testFindSupportsHyphenatedTableAndPrimaryKeyNames(): void
    {
        $this->pdo->exec('CREATE TABLE `user-records` (`record-id` INTEGER PRIMARY KEY)');
        $this->pdo->exec('INSERT INTO `user-records` (`record-id`) VALUES (42)');

        $repository = $this->repository();
        $repository->useTableName('user-records');
        $repository->usePrimaryKey('record-id');

        self::assertInstanceOf(TestEntity::class, $repository->find(42));
    }


    #[DataProvider('invalidPagination')]
    public function testFindByRejectsInvalidPagination(?int $limit, ?int $offset): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->repository()->findBy([], limit: $limit, offset: $offset);
    }

    /**
     * @return array<string, array{?int, ?int}>
     */
    public static function invalidPagination(): array
    {
        return [
            'negative limit' => [-1, null],
            'negative offset' => [1, -1],
            'offset without limit' => [null, 1],
        ];
    }

    public function testFindByRejectsUnsafeCriteriaIdentifiers(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->repository()->findBy(['id; DROP TABLE entities' => 1]);
    }

    public function testFindByRejectsUnsafeOrderColumn(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->repository()->findBy([], ['id DESC; DROP TABLE entities' => '']);
    }

    #[DataProvider('invalidOrderDirections')]
    public function testFindByRejectsInvalidOrderDirection(mixed $direction): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->repository()->findBy([], ['id' => $direction]);
    }

    /**
     * @return array<string, array{string|int}>
     */
    public static function invalidOrderDirections(): array
    {
        return [
            'unsafe direction' => ['DESC; DROP TABLE entities'],
            'non-string direction' => [1],
        ];
    }

    public function testFindByRejectsUnsupportedCriteriaValues(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->repository()->findBy(['id' => ['not', 'supported']]);
    }

    public function testRepositoryRejectsInvalidEntityClass(): void
    {
        $this->expectException(InvalidArgumentException::class);

        new BaseRepository($this->pdo, \stdClass::class);
    }

    public function testRepositoryRejectsInvalidTableNameBeforeQuerying(): void
    {
        $repository = $this->repository();
        $repository->useTableName('entities; DROP TABLE users');

        $this->expectException(InvalidArgumentException::class);

        $repository->find(1);
    }

    public function testFindByRejectsInvalidPrimaryKey(): void
    {
        $repository = $this->repository();
        $repository->usePrimaryKey('id OR 1=1');

        $this->expectException(InvalidArgumentException::class);

        $repository->find(1);
    }

    public function testPdoExceptionsFromAnActualDatabaseFailureArePreserved(): void
    {
        $repository = $this->repository();
        $repository->useTableName('missing_entities');

        $this->expectException(PDOException::class);

        $repository->findBy([]);
    }

    /**
     * @param list<EntityInterface> $entities
     * @return list<?int>
     */
    private function entityIds(array $entities): array
    {
        return array_map(static fn (EntityInterface $entity): ?int => $entity->getId(), $entities);
    }

    private function repository(): TestRepository
    {
        return new TestRepository($this->pdo);
    }
}
