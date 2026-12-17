<?php

namespace Structurize\Structurize\Bricks;

use Structurize\Structurize\StructurizeApi;

class CompanFromVat extends StructurizeApi implements Brick
{
    public function __construct(
        private string $countrycode,
        private string $vatnumber
    ) {}

    public function __toString()
    {
        return json_encode(["brick" => "company.fromvat", "parameters" => ["countrycode" => $this->countrycode, "vatnumber" => $this->vatnumber]]);
    }
}
