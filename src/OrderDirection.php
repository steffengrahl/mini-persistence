<?php

declare(strict_types=1);

namespace MiniPersistence;

use InvalidArgumentException;

final class OrderDirection
{
    public const string ASC = 'ASC';
    public const string DESC = 'DESC';
    public const string NONE = '';

    public static function from(string $direction): string
    {
        return match (strtoupper($direction)) {
            self::ASC => self::ASC,
            self::DESC => self::DESC,
            self::NONE => self::NONE,
            default => throw new InvalidArgumentException('Ordering direction must be ASC, DESC, or empty.'),
        };
    }
}
