<?php

namespace App\Entity;

use App\Framework\Entity\RestEntity;
use App\Repository\FelhasznaloRepository;
use DateTimeInterface;
use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\GeneratedValue;
use Doctrine\ORM\Mapping\Id;
use Doctrine\ORM\Mapping\Table;

#[Entity(repositoryClass: FelhasznaloRepository::class)]
#[Table(name: 'felhasznalo')]
class Felhasznalo extends RestEntity
{
    // rögzítjük a roleokat konstansként, mindig ezt használjuk! így a hibalehetőség zéró, hogy az értéket valahol rosszul adjuk meg
    const string ROLE_VASARLO = 'vasarlo';
    const string ROLE_ADMIN = 'admin';

    // a jelszó hash eléggé szenzitív információ, kizárjuk a szérializációból
    protected array $exclude = [
        'jelszo_hash'
    ];

    #[Id]
    #[GeneratedValue]
    #[Column(type: 'integer')]
    protected int $id;

    #[Column(type: 'string', length: 190, nullable: false)]
    private string $email;

    #[Column(type: 'string', length: 255, nullable: false)]
    private string $jelszo_hash;

    #[Column(type: 'string', length: 100, nullable: false)]
    protected string $nev;

    #[Column(type: 'string', length: 30, nullable: true)]
    protected ?string $telefon = null;

    #[Column(type: 'string', length: 7, nullable: false)]
    protected string $szerepkor = 'vasarlo';

    #[Column(type: 'integer', nullable: false)]
    protected int $aktiv = 1;

    #[Column(type: 'datetime', nullable: false)]
    protected DateTimeInterface $regisztralt;

    #[Column(type: 'datetime', nullable: true)]
    protected ?DateTimeInterface $utolso_belepes = null;

    public function __construct() {
        // bár az adatbázis kikényszeríti egy current_timestamp() defaultal, de nem bízzuk a véletlenre
        $this->regisztralt = new \DateTime();
    }

    /**
     * @return string
     */
    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * @param string $email
     * @return Felhasznalo
     */
    public function setEmail(string $email): Felhasznalo
    {
        $this->email = $email;
        return $this;
    }

    /**
     * @return string
     */
    public function getJelszoHash(): string
    {
        return $this->jelszo_hash;
    }

    /**
     * @param string $jelszo_hash
     * @return Felhasznalo
     */
    public function setJelszoHash(string $jelszo_hash): Felhasznalo
    {
        $this->jelszo_hash = $jelszo_hash;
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
     * @return Felhasznalo
     */
    public function setNev(string $nev): Felhasznalo
    {
        $this->nev = $nev;
        return $this;
    }

    /**
     * @return string|null
     */
    public function getTelefon(): ?string
    {
        return $this->telefon;
    }

    /**
     * @param string|null $telefon
     * @return Felhasznalo
     */
    public function setTelefon(?string $telefon): Felhasznalo
    {
        $this->telefon = $telefon;
        return $this;
    }

    /**
     * @return string
     */
    public function getSzerepkor(): string
    {
        return $this->szerepkor;
    }

    /**
     * @param string $szerepkor
     * @return Felhasznalo
     */
    public function setSzerepkor(string $szerepkor): Felhasznalo
    {
        $this->szerepkor = $szerepkor;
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
     * @return Felhasznalo
     */
    public function setAktiv(int $aktiv): Felhasznalo
    {
        $this->aktiv = $aktiv;
        return $this;
    }

    /**
     * @return DateTimeInterface
     */
    public function getRegisztralt(): DateTimeInterface
    {
        return $this->regisztralt;
    }

    /**
     * @param DateTimeInterface $regisztralt
     * @return Felhasznalo
     */
    public function setRegisztralt(DateTimeInterface $regisztralt): Felhasznalo
    {
        $this->regisztralt = $regisztralt;
        return $this;
    }

    /**
     * @return DateTimeInterface
     */
    public function getUtolsoBelepes(): DateTimeInterface
    {
        return $this->utolso_belepes;
    }

    /**
     * @param DateTimeInterface $utolso_belepes
     * @return Felhasznalo
     */
    public function setUtolsoBelepes(DateTimeInterface $utolso_belepes): Felhasznalo
    {
        $this->utolso_belepes = $utolso_belepes;
        return $this;
    }

}
