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

    /**
     * @return string
     */
    public function getSku(): string
    {
        return $this->sku;
    }

    /**
     * @param string $sku
     * @return Termek
     */
    public function setSku(string $sku): Termek
    {
        $this->sku = $sku;
        return $this;
    }

    /**
     * @return int
     */
    public function getKategoriaId(): int
    {
        return $this->kategoria_id;
    }

    /**
     * @param int $kategoria_id
     * @return Termek
     */
    public function setKategoriaId(int $kategoria_id): Termek
    {
        $this->kategoria_id = $kategoria_id;
        return $this;
    }

    /**
     * @return string
     */
    public function getNev(): string
    {
        return $this->nev;
    }

    /**
     * @param string $nev
     * @return Termek
     */
    public function setNev(string $nev): Termek
    {
        $this->nev = $nev;
        return $this;
    }

    /**
     * @return string
     */
    public function getSlug(): string
    {
        return $this->slug;
    }

    /**
     * @param string $slug
     * @return Termek
     */
    public function setSlug(string $slug): Termek
    {
        $this->slug = $slug;
        return $this;
    }

    /**
     * @return string
     */
    public function getGyarto(): string
    {
        return $this->gyarto;
    }

    /**
     * @param string $gyarto
     * @return Termek
     */
    public function setGyarto(string $gyarto): Termek
    {
        $this->gyarto = $gyarto;
        return $this;
    }

    /**
     * @return string
     */
    public function getLeiras(): string
    {
        return $this->leiras;
    }

    /**
     * @param string $leiras
     * @return Termek
     */
    public function setLeiras(string $leiras): Termek
    {
        $this->leiras = $leiras;
        return $this;
    }

    /**
     * @return int
     */
    public function getArHuf(): int
    {
        return $this->ar_huf;
    }

    /**
     * @param int $ar_huf
     * @return Termek
     */
    public function setArHuf(int $ar_huf): Termek
    {
        $this->ar_huf = $ar_huf;
        return $this;
    }

    /**
     * @return int
     */
    public function getKeszletDb(): int
    {
        return $this->keszlet_db;
    }

    /**
     * @param int $keszlet_db
     * @return Termek
     */
    public function setKeszletDb(int $keszlet_db): Termek
    {
        $this->keszlet_db = $keszlet_db;
        return $this;
    }

    /**
     * @return int
     */
    public function getMinKeszlet(): int
    {
        return $this->min_keszlet;
    }

    /**
     * @param int $min_keszlet
     * @return Termek
     */
    public function setMinKeszlet(int $min_keszlet): Termek
    {
        $this->min_keszlet = $min_keszlet;
        return $this;
    }

    /**
     * @return string
     */
    public function getKepUrl(): string
    {
        return $this->kep_url;
    }

    /**
     * @param string $kep_url
     * @return Termek
     */
    public function setKepUrl(string $kep_url): Termek
    {
        $this->kep_url = $kep_url;
        return $this;
    }

    /**
     * @return int
     */
    public function getAktiv(): int
    {
        return $this->aktiv;
    }

    /**
     * @param int $aktiv
     * @return Termek
     */
    public function setAktiv(int $aktiv): Termek
    {
        $this->aktiv = $aktiv;
        return $this;
    }

    /**
     * @return DateTimeInterface|null
     */
    public function getLetrehozva(): ?DateTimeInterface
    {
        return $this->letrehozva;
    }

    /**
     * @param DateTimeInterface|null $letrehozva
     * @return Termek
     */
    public function setLetrehozva(?DateTimeInterface $letrehozva): Termek
    {
        $this->letrehozva = $letrehozva;
        return $this;
    }

    /**
     * @return DateTimeInterface|null
     */
    public function getModositva(): ?DateTimeInterface
    {
        return $this->modositva;
    }

    /**
     * @param DateTimeInterface|null $modositva
     * @return Termek
     */
    public function setModositva(?DateTimeInterface $modositva): Termek
    {
        $this->modositva = $modositva;
        return $this;
    }

}
