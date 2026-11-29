<?php

namespace App\Entity;

use App\Framework\Entity\RestEntity;
use App\Repository\KategoriaRepository;
use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\GeneratedValue;
use Doctrine\ORM\Mapping\Id;
use Doctrine\ORM\Mapping\Table;

#[Entity(repositoryClass: KategoriaRepository::class)]
#[Table(name: 'kategoria')]
class Kategoria extends RestEntity
{
    #[Id]
    #[GeneratedValue]
    #[Column(type: 'integer')]
    protected int $id;

    #[Column(type: 'string', length: 50, nullable: false)]
    protected string $slug;

    #[Column(type: 'string', length: 100, nullable: false)]
    protected string $nev;

    #[Column(type: 'integer', nullable: false)]
    protected int $sorrend = 0;

}
