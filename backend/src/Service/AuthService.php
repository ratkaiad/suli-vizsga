<?php

namespace App\Service;

use App\Service\CoreService;
use Symfony\Component\PasswordHasher\Hasher\NativePasswordHasher;

class AuthService extends CoreService
{

    /**
     * Hashelünk egy passwordot, mindenhol ezt használjuk ha ilyen kell
     *
     * @param string $password
     * @return string
     */
    public static function createHash(string $password): string {

        $hasher = new NativePasswordHasher(cost: 12);
        $hash = $hasher->hash($password);

        if ($hasher->verify($hash, $password))
            return $hash;

        throw new \LogicException('Password hash does not match password, CRITICAL');
    }

    /**
     * Ellenőrzünk egy hashelt jelszót, mindenhol ezt használjuk az ellenőrzéshez kötelezően!
     * @param string $password
     * @param string $hash
     * @return bool
     */
    public static function verifyHash(string $password, string $hash): bool {
        $hasher = new NativePasswordHasher(cost: 12);
        return $hasher->verify($hash, $password);
    }

}
