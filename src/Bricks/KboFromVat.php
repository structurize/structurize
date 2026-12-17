<?php

namespace Structurize\Structurize\Bricks;

use Structurize\Structurize\StructurizeApi;

/**
 * Brick kbo.fromvat: Belgian company data from the KBO, by VAT or enterprise number.
 *
 * Not found in the KBO copy of Structurize? With $webservice the KBO Public Search webservice is
 * queried; with $vies the VAT number is then checked in VIES (name and address only).
 * The "source" field of the answer says where the data comes from: kbo, kbo_webservice or vies.
 */
class KboFromVat extends StructurizeApi implements Brick
{
    public function __construct(
        private string $vatnumber,
        private bool $webservice = false,
        private bool $vies = false
    ) {}

    public function __toString()
    {
        return json_encode([
            "brick"      => "kbo.fromvat",
            "parameters" => [
                "vatnumber"  => $this->vatnumber,
                "webservice" => $this->webservice,
                "vies"       => $this->vies,
            ],
        ]);
    }
}
