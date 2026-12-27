<?php

declare(strict_types=1);

namespace MiniPersistence;

interface IdentifierQuoter
{
    public function quoteIdentifier(string $identifier): string;
}
