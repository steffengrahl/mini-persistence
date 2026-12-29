<?php

declare(strict_types=1);

namespace MiniPersistence\Tests;

use MiniPersistence\BaseRepository;
use MiniPersistence\EntityInterface;
use MiniPersistence\IdentifierQuoter;
use MiniPersistence\MySqlIdentifierQuoter;
use MiniPersistence\StandardIdentifierQuoter;
use PDO;
use PDOStatement;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class IdentifierQuoterTest extends TestCase
{
    public function testStandardIdentifierQuoterEscapesDoubleQuotes(): void
    {
        self::assertSame('"my""table"', (new StandardIdentifierQuoter())->quoteIdentifier('my"table'));
    }

    #[DataProvider('mySqlIdentifiers')]
    public function testMySqlIdentifierQuoterEscapesBackticks(string $identifier, string $quotedIdentifier): void
    {
        self::assertSame($quotedIdentifier, (new MySqlIdentifierQuoter())->quoteIdentifier($identifier));
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function mySqlIdentifiers(): array
    {
        return [
            'simple identifier' => ['users', '`users`'],
            'reserved word' => ['select', '`select`'],
            'empty identifier' => ['', '``'],
            'embedded backtick' => ['my`table', '`my``table`'],
            'multiple backticks' => ['a``b`c', '`a````b``c`'],
            'special characters and dot' => ['schema.table-name', '`schema.table-name`'],
        ];
    }

    #[DataProvider('driverQuotingStyles')]
    public function testRepositoryChoosesQuotingFromPdoDriver(
        string $driver,
        string $quotedTableName,
        string $quotedColumnName
    ): void {
        $statement = $this->statement();
        $preparedQuery = null;
        $pdo = $this->createMock(PDO::class);
        $pdo->expects(self::once())
            ->method('getAttribute')
            ->with(PDO::ATTR_DRIVER_NAME)
            ->willReturn($driver);
        $pdo->expects(self::once())
            ->method('prepare')
            ->willReturnCallback(static function (string $query) use (&$preparedQuery, $statement): PDOStatement {
                $preparedQuery = $query;

                return $statement;
            });

        $this->repository($pdo)->findBy([], ['id' => 'ASC']);

        self::assertIsString($preparedQuery);
        self::assertStringContainsString('FROM ' . $quotedTableName, $preparedQuery);
        self::assertStringContainsString('ORDER BY ' . $quotedColumnName, $preparedQuery);
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function driverQuotingStyles(): array
    {
        return [
            'MySQL' => ['mysql', '`entities`', '`id`'],
            'SQLite' => ['sqlite', '"entities"', '"id"'],
            'PostgreSQL' => ['pgsql', '"entities"', '"id"'],
        ];
    }

    public function testExplicitIdentifierQuoterOverridesPdoDriver(): void
    {
        $statement = $this->statement();
        $preparedQuery = null;
        $pdo = $this->createMock(PDO::class);
        $pdo->expects(self::never())->method('getAttribute');
        $pdo->expects(self::once())
            ->method('prepare')
            ->willReturnCallback(static function (string $query) use (&$preparedQuery, $statement): PDOStatement {
                $preparedQuery = $query;

                return $statement;
            });
        $identifierQuoter = new class implements IdentifierQuoter {
            public function quoteIdentifier(string $identifier): string
            {
                return '[' . $identifier . ']';
            }
        };

        $this->repository($pdo, $identifierQuoter)->findBy([], ['id' => 'ASC']);

        self::assertIsString($preparedQuery);
        self::assertStringContainsString('FROM [entities]', $preparedQuery);
        self::assertStringContainsString('ORDER BY [id]', $preparedQuery);
    }

    private function repository(PDO $pdo, ?IdentifierQuoter $identifierQuoter = null): BaseRepository
    {
        return new class ($pdo, $identifierQuoter) extends BaseRepository {
            public function __construct(PDO $pdo, ?IdentifierQuoter $identifierQuoter)
            {
                parent::__construct($pdo, TestEntity::class, $identifierQuoter);
                $this->tableName = 'entities';
            }

            protected function insert(EntityInterface $entity): void
            {
            }

            protected function update(EntityInterface $entity): void
            {
            }
        };
    }

    private function statement(): PDOStatement
    {
        $statement = $this->createMock(PDOStatement::class);
        $statement->method('setFetchMode')->willReturn(true);
        $statement->method('execute')->willReturn(true);
        $statement->method('fetchAll')->willReturn([]);
        $statement->method('errorCode')->willReturn('00000');

        return $statement;
    }
}
