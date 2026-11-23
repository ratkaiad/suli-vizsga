<?php

namespace App\Framework\Entity;

/**
 * Nagyon egyszerű alapentitásunk, gyakorlatilag csak a saját entity Traitünket használja. Minden
 * entitásunk a projektben ezt az alapentitást fogja származtatni, így a szérializált kimeneteink
 * is egységesek lesznek.
 */
class RestEntity implements \JsonSerializable
{
    use RestEntityTrait;
}
