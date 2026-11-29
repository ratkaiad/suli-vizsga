<?php

namespace App\Entity;

use App\Framework\Entity\RestEntity;
use App\Repository\TermekRepository;
use DateTimeInterface;
use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\GeneratedValue;
use Doctrine\ORM\Mapping\Id;
use Doctrine\ORM\Mapping\Table;

#[Entity(repositoryClass: TermekRepository::class)]
#[Table(name: 'termek')]
class Termek extends RestEntity
{
    #[Id]
    #[GeneratedValue]
    #[Column(type: 'integer')]
    protected int $id;

    #[Column(type: 'string', length: 40, nullable: false)]
    protected string $sku;

    #[Column(type: 'integer', nullable: false)]
    protected int $kategoria_id;

    #[Column(type: 'string', length: 150, nullable: false)]
    protected string $nev;

    #[Column(type: 'string', length: 160, nullable: false)]
    protected string $slug;

    #[Column(type: 'string', length: 100, nullable: true)]
    protected string $gyarto;

    #[Column(type: 'text', nullable: true)]
    protected string $leiras;

    #[Column(type: 'integer', nullable: false)]
    protected int $ar_huf;

    #[Column(type: 'integer', nullable: false)]
    protected int $keszlet_db;

    #[Column(type: 'integer', nullable: false)]
    protected int $min_keszlet;

    #[Column(type: 'string', length: 255, nullable: false)]
    protected string $kep_url;

    #[Column(type: 'integer', nullable: false)]
    protected int $aktiv = 1;

    #[Column(type: 'datetime', nullable: true)]
    protected ?DateTimeInterface $letrehozva = null;

    #[Column(type: 'datetime', nullable: true)]
    protected ?DateTimeInterface $modositva = null;

}
