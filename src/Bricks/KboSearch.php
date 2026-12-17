<?php

namespace Structurize\Structurize\Bricks;

use Structurize\Structurize\StructurizeApi;

/**
 * Brick kbo.search: Belgian companies by name from the KBO.
 *
 * The name must start with $name (at least 3 characters); official name, abbreviation and
 * commercial name all count. Optionally only within one $zipcode. Returns at most $limit (max 25)
 * hits with number, name, legal form and registered address; use KboFromVat for the full data.
 */
class KboSearch extends StructurizeApi implements Brick
{
    public function __construct(
        private string $name,
        private ?string $zipcode = null,
        private int $limit = 10
    ) {}

    public function __toString()
    {
        return json_encode([
            "brick"      => "kbo.search",
            "parameters" => [
                "name"    => $this->name,
                "zipcode" => $this->zipcode,
                "limit"   => $this->limit,
            ],
        ]);
    }
}
