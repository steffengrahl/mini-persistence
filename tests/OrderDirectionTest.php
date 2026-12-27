<?php

declare(strict_types=1);

namespace MiniPersistence\Tests;

use InvalidArgumentException;
use MiniPersistence\OrderDirection;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class OrderDirectionTest extends TestCase
{
    #[DataProvider('validDirections')]
    public function testFromReturnsCanonicalDirection(string $direction, string $expected): void
    {
        self::assertSame($expected, OrderDirection::from($direction));
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function validDirections(): array
    {
        return [
            'ascending' => ['ASC', OrderDirection::ASC],
            'lowercase ascending' => ['asc', OrderDirection::ASC],
            'descending' => ['DESC', OrderDirection::DESC],
            'lowercase descending' => ['desc', OrderDirection::DESC],
            'no direction' => ['', OrderDirection::NONE],
        ];
    }

    #[DataProvider('invalidDirections')]
    public function testFromRejectsInvalidDirection(string $direction): void
    {
        $this->expectException(InvalidArgumentException::class);

        OrderDirection::from($direction);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidDirections(): array
    {
        return [
            'other token' => ['SIDEWAYS'],
            'sql expression' => ['DESC; DROP TABLE entities'],
        ];
    }
}
