<?php

namespace App\Service;

use Psr\Log\LoggerInterface;
use Psr\Log\LogLevel;
use Symfony\Component\DependencyInjection\ParameterBag\ParameterBagInterface;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Contracts\Service\Attribute\Required;
use Throwable;

/**
 * Minden a backend projektünkben lévő service őse, ami az alapszolgáltatásokat fogja
 * az összes származtatott osztályunkban biztosítani (logolás, hibakeresés, stb.)
 */
class CoreService
{
    /**
     * Alapértelmezett logger channel neve, ezt felülírhatjuk a többi osztályban
     * @var string
     */
    public string $loggerChannel = 'app';

    /**
     * Itt tároljuk az aktutális loggert
     * Ne használjuk közvetlenül - erre való a @see CoreService::log() metódus
     *
     * @var LoggerInterface
     */
    protected LoggerInterface $logger;

    /**
     * Itt tároljuk a loggereket
     * Ne használjuk közvetlenül ezeket - erre való a @see CoreService::log() metódus
     *
     * @var LoggerInterface[]
     */
    protected array $loggers;

    /**
     * Saját adatbázis service gyors, külön DI nélküli eléréséhez shortcut
     * @var Db
     */
    protected Db $db;

    /**
     * A Symfony által biztosított paraméterek gyors eléréséhez shortcut
     * @var ParameterBagInterface
     */
    protected ParameterBagInterface $parameterBag;

    /**
     * Lehet, hogy service-n belül is szükségünk lesz a requestek eléréséhez, ezt a request stackon keresztül megtehetjük
     * @var RequestStack
     */
    protected RequestStack $requestStack;

    /**
     * A Symfony DI miatt az osztályt mindenképpen inicializálnunk kell, ezt a required
     * annotációval fogjuk megtenni.
     *
     * @param Db $db
     * @param LoggerInterface $logger
     * @param ParameterBagInterface $parameterBag
     * @param RequestStack $requestStack
     */
    #[Required]
    public function initCoreServices(Db $db, LoggerInterface $logger, ParameterBagInterface $parameterBag, RequestStack $requestStack): void
    {
        $this->db = $db;
        $this->parameterBag = $parameterBag;
        $this->requestStack = $requestStack;

        // eltároljuk az összes loggert, ami érdekes lehet
        // jelenleg csak az app-ot használjuk, de egy ekkora projektnél simán képbe jöhet pl. a cron, command, stb.
        $this->loggers = [
            'app' => $logger
        ];

        // ha van "loggerChannel" osztályváltozó beállítva pl. a CoreService-ből származtatott
        // osztályban, akkor az lesz a default logger
        $this->logger = $this->loggers[$this->loggerChannel] ?? $this->loggers['app'];
    }

    /**
     * Ezen keresztül log-oljunk mindenhol. Azért kerül ez ide, mert a core service-t mindenhol meg fogjuk hivatkozni,
     * tehát mindenhol elérjük a projekten belül.
     *
     * @param string $msg
     * @param array $context
     * @param string $level
     * @param string|null $method
     * @param int|null $line
     */
    public function log(string $msg, array $context = [], string $level = LogLevel::INFO, ?string $method = null, ?int $line = null) : void
    {
        // deklarálunk egy debug tömböt mert később lehetséges, hogy használni fogjuk
        $debug = [];
        // megpróbáljuk a method és line argumentumokból összerakni a bekövetkezés helyét
        $prefix = "[$method():$line]";

        // még egyszer ráellenőrzünk a method és a line értékeire, ha mindkettő null, akkor
        // a PHP debug_backtrace alapján próbálunk meg logolni
        if ($method === null && $line === null) {
            $debug = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS)[1];
            $prefix = '[' . $debug['class'] . /*'::' . $debug['function'] .*/ ':' . $debug['line'] . ']';
        }

        // ezután meghívjuk a logger eredeti logolós funkcióját
        $this->logger->log(
            $level,
            "$prefix $msg",
            $context
        );

    }

    /**
     * Kényelmi funkció a gyorsabb exception logoláshoz
     *
     * @param Throwable $e
     * @param string $errorLevel
     * @param string|null $method
     * @param int|null $line
     * @param string|null $signature
     */
    public function logException(Throwable $e, string $errorLevel = LogLevel::ERROR, ?string $method = null, ?int $line = null, ?string $signature = null): void
    {
        // ha még sincs loggerünk - muszáj erre rácheckelni, mert simán előfordulhat
        if ($this->logger !== null) {
            $this->log('[exception] ['.get_class($e).'] ' . $signature . $e->getMessage(), (array) $e, $errorLevel, $method, $line);
        }
    }

}
