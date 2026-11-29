<?php

namespace App\Entity;

use App\Framework\Entity\RestEntity;
use App\Repository\AnyagRepository;
use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\GeneratedValue;
use Doctrine\ORM\Mapping\Id;
use Doctrine\ORM\Mapping\Table;

#[Entity(repositoryClass: AnyagRepository::class)]
#[Table(name: 'anyag')]
class Anyag extends RestEntity
{
    #[Id]
    #[GeneratedValue]
    #[Column(type: 'integer')]
    protected int $id;

    #[Column(type: 'string', length: 50, nullable: false)]
    protected string $nev;

    /**
     * @return string
     */
    public function getNev(): string
    {
        return $this->nev;
    }

    /**
     * @param string $nev
     * @return Anyag
     */
    public function setNev(string $nev): Anyag
    {
        $this->nev = $nev;
        return $this;
    }

}
