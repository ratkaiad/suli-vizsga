<?php

namespace App\Entity;

use App\Framework\Entity\RestEntity;
use App\Repository\FelhasznaloTokenRepository;
use Doctrine\ORM\Mapping\Column;
use Doctrine\ORM\Mapping\Entity;
use Doctrine\ORM\Mapping\GeneratedValue;
use Doctrine\ORM\Mapping\Id;
use Doctrine\ORM\Mapping\Table;

#[Entity(repositoryClass: FelhasznaloTokenRepository::class)]
#[Table(name: 'felhasznalo_token')]
class FelhasznaloToken extends RestEntity
{
    #[Id]
    #[GeneratedValue]
    #[Column(type: 'integer')]
    protected int $id;

    #[Column(type: 'string', length: 512, nullable: false)]
    protected string $token;

    #[Column(type: 'integer', nullable: false)]
    protected int $felhasznalo_id;

    /**
     * @return string
     */
    public function getToken(): string
    {
        return $this->token;
    }

    /**
     * @param string $token
     * @return FelhasznaloToken
     */
    public function setToken(string $token): FelhasznaloToken
    {
        $this->token = $token;
        return $this;
    }

    /**
     * @return int
     */
    public function getFelhasznaloId(): int
    {
        return $this->felhasznalo_id;
    }

    /**
     * @param int $felhasznalo_id
     * @return FelhasznaloToken
     */
    public function setFelhasznaloId(int $felhasznalo_id): FelhasznaloToken
    {
        $this->felhasznalo_id = $felhasznalo_id;
        return $this;
    }

}
