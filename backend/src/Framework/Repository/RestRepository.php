<?php

namespace App\Framework\Repository;

use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class RestRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        $entity = str_replace([
            'Repository\\',
            'Repository'
        ], [
            'Entity\\',
            ''
        ], get_class($this));

        parent::__construct(
            $registry,
            $entity
        );
    }
}
