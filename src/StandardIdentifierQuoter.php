<?php

declare(strict_types=1);

namespace MiniPersistence;

final class StandardIdentifierQuoter implements IdentifierQuoter
{
    public function quoteIdentifier(string $identifier): string
    {
        return '"' . str_replace('"', '""', $identifier) . '"';
    }
}
