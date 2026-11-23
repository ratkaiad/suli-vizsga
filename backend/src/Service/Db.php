<?php

namespace App\Service;

use Doctrine\Persistence\ObjectRepository;
use Psr\Log\LoggerAwareInterface;
use Psr\Log\LoggerInterface;
use Throwable;

class Db implements LoggerAwareInterface {

    /**
     * Az elérhető entitás managereket tároljuk itt, amiből a tervek szerint csak egy lesz.
     * @var array
     */
    private array $entityManagers = [];

    /**
     * @var LoggerInterface
     */
    private LoggerInterface $logger;

    /**
     * Argumentumként átadjuk az összes entity managert, amire szükségünk lehet a projektünkben
     *
     * @param array $entityManagers
     *
     * @example arguments:
     * @example $entityManagers: [ auth: "@doctrine.orm.auth_entity_manager", app: "@doctrine.orm.app_entity_manager"]
     */
    public function __construct(array $entityManagers)
    {
        foreach ($entityManagers as $entityManager) {
            $this->entityManagers[array_key_first($entityManager)] = reset($entityManager);
        }
    }

    /**
     * Visszaadunk egy a key értékének megfelelő entitás managert
     *
     * @param $key
     * @return mixed
     */
    public function getEm($key): mixed
    {
        return $this->entityManagers[$key];
    }

    /**
     * Egy entitás osztály vagy egy entitás név alapján (névtér alapján, tehát ClassName::class)
     * megpróbáljuk megkeresni a megfelelő entitás managert, mivel a doctrine esetén több is lehet,
     * sőt a projektünkben is kettő van (auth, app)
     *
     * @param mixed $entityOrNamespace
     * @return mixed
     */
    public function getEmByNamespace(mixed $entityOrNamespace): mixed
    {
        // php explode segítségével felbontjuk a névteret darabokra.
        // ha stringben névteret kaptunk pl. App\\Entity\\User akkor az ugyanaz mintha a get_class(User)-t kaptuk volna
        // az exploden belül ezért figyeljük, hogy ez egy objektum vagy csak string
        $parts = explode('\\', (is_object($entityOrNamespace) ? get_class($entityOrNamespace) : $entityOrNamespace));

        // az előbb kapott parts tömböt újra összeállítjuk, de magát a class nevet már lehagyjuk róla, nekünk csak a névtér kell
        $entityNamespace = join('\\', array_slice($parts, 0, count($parts) - 1));

        // végignézzük az entitás managerek tömbjét egy foreach ciklussal
        foreach ($this->entityManagers as $key => $value) {
            // a getEm() segítségével a doctrinetől lekérjük az aktuális entitás manager regisztrált entitás névtereit
            $entityNamespaces = $this->getEm($key)->getConfiguration()->getEntityNamespaces();
            // a lekérdezett névtereket végignézzük egy foreach ciklussal
            foreach ($entityNamespaces as $alias => $_entityNamespace) {
                // ha a metódusunk argumentumában átadott entitás névtér pontosan megfelel a lekérdezett
                // névterekből éppen beolvasottnak, akkor simán egy return-al visszaadjuk magát a managert
                // a getEm() metóduson keresztül
                if ($entityNamespace == $_entityNamespace) {
                    return $this->getEm($key);
                }
            }
        }

        // ha a fenti foreach nem hozott eredményt, akkor egyértelműen nincs ilyen entitás
        // regiszttrálva a névtérbe, ezért critical-t naplózunk és az egészet egy LogicException-ba
        // tesszük, ami blokkolja a további futást
        $this->logger->critical("$entityNamespace not exists in " . __METHOD__ . ':' . __LINE__);
        throw new \LogicException("$entityNamespace not exists");
    }

    /**
     * Visszaadja a megadott class-hoz tartozó entitymanager repository-ját.
     *
     * @param mixed $entityOrNamespace
     * @return ObjectRepository
     */
    public function repo(mixed $entityOrNamespace): ObjectRepository
    {
        return $this
            ->getEmByNamespace($entityOrNamespace)
            ->getRepository(
                (is_object($entityOrNamespace) ? get_class($entityOrNamespace) : $entityOrNamespace)
            );
    }

    /**
     * Perzisztálásra jelöli a kapott entitást.
     *
     * @param $entity
     * @throws Throwable
     */
    public function persist($entity): void
    {
        $this->getEmByNamespace($entity)->persist($entity);
    }

    /**
     * Elmenti a kapott entitást.
     *
     * @param $entity
     * @throws Throwable
     */
    public function save($entity): void
    {
        $this->persist($entity);
        $this->getEmByNamespace($entity)->flush();
    }

    /**
     * Törli a kapott entitást.
     *
     * @param $entity
     * @throws Throwable
     */
    public function remove($entity): void
    {
        $this->getEmByNamespace($entity)->remove($entity);
        $this->getEmByNamespace($entity)->flush();
    }

    /**
     * Sets a logger instance on the object.
     *
     * @param LoggerInterface $logger
     *
     * @return void
     */
    public function setLogger(LoggerInterface $logger): void
    {
        $this->logger = $logger;
    }

}
