<?php

namespace MiniPersistence;

interface EntityInterface
{
    public function getId(): ?int;

    public function setId(int $id): void;
}
