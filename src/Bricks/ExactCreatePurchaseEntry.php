<?php

namespace Structurize\Structurize\Bricks;

use Structurize\Structurize\StructurizeApi;

class ExactCreatePurchaseEntry extends StructurizeApi implements Brick
{
    public function __construct(
        private string $tenantKey,
        private ?int $division,
        private array $data,
        private ?string $result = "",
        private ?string $key = null
    ) {}

    public function __toString(): string
    {
        return json_encode([
            "brick"      => "exact.createPurchaseEntry",
            "parameters" => [
                "tenant_key" => $this->tenantKey,
                "division"   => $this->division,
                "data"       => $this->data,
                "result"     => $this->result,
                "key"        => $this->key,
            ],
        ]) ?: '{}';
    }
}
