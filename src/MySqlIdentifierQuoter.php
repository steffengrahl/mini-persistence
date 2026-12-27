<?php

declare(strict_types=1);

namespace MiniPersistence;

final class MySqlIdentifierQuoter implements IdentifierQuoter
{
    public function quoteIdentifier(string $identifier): string
    {
        return '`' . str_replace('`', '``', $identifier) . '`';
    }
}
