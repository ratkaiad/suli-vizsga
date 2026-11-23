<?php

namespace App\Framework\Entity;

use Error;
use Symfony\Component\Validator\ConstraintViolation;

/**
 * Nagyon egyszerű trait, ami ay adatok szérializálását intézi el központilag.
 */
trait RestEntityTrait
{
    /**
     * Kézi mezőkizárások, ezt az adott entitásban írjuk felül!
     *
     * @var array
     */
    protected array $exclude = [];

    /**
     * Mezőkhöz kapcsolódó hibákat tartalmazza.
     *
     * @var array
     */
    protected array $_errors = [];

    /**
     * Alapértelmezett kizárások, mivel nem kellenek nekünk a doctrine, a symfony és a php internal mezői
     *
     * @var array|string[]
     */
    private array $_defaultExclude = [
        // doctrine proxy mezők
        '__initializer__',
        '__isInitialized__',
        '__cloner__',
        // saját logikánk plusz mezői
        '_errors'
    ];

    /**
     * Ez a metódusunk fogja a saját "szabványunk" szerint szérializálni a kimeneteket. Nagyon egyszerűen
     * írjuk meg, csak az exclude tömböt figyeljük, hogy tudjuk majd finomhangolni a visszaadott adatokat.
     *
     * @return array
     */
    public function jsonSerialize(): array
    {
        // ez lesz a végleges datasetünk, amit renderelnünk kell
        $data = get_object_vars($this);

        // ami az exclude-ba került, kivesszük a szerializálandó mezők közül
        if (!empty($this->exclude)) {
            foreach ($this->exclude as $field) {
                unset($data[$field]);
            }
        }

        // default kivételek, pl. php saját internal mezői
        foreach ($this->_defaultExclude as $exclude) {
            if (isset($data[$exclude]))
                unset($data[$exclude]);
        }

        // az exlude-t és a default exclude-t is kivesszük a szérializált adatokból, ezek csak belső változók
        unset($data['exclude']);
        unset($data['_defaultExclude']);

        // egyéb műveletek végzése a végső adatokon
        foreach ($data as $key => $value) {

            // minden datetime ojektumot egyszerűsítünk
            if ($value instanceof \DateTimeInterface)
                $data[$key] = $value->format('Y-m-d H:i:s');

            // bármilyen egyéb adta kozmetika még jöhet ide
        }

        return $data;
    }

    /**
     * @return array
     */
    public function _getErrors(): array
    {
        return $this->_errors;
    }

    /**
     * @param array $errors
     * @return RestEntity|RestEntityTrait
     */
    public function _addErrors(array $errors): self
    {
        foreach ($errors as $error) {
            $this->_addError($error);
        }

        return $this;
    }

    /**
     * Hozzáad egy hibát az _errors-hoz, lehet ez pl. symfony ConstraintViolation.
     *
     * @param $error
     * @return RestEntity|RestEntityTrait
     */
    public function _addError($error): self
    {
        // ne duplikáljuk a hibaüzeneteket
        if (array_any($this->_errors, fn($_error) => $error == $_error)) {
            return $this;
        }

        if ($error instanceof ConstraintViolation || $error instanceof Error) {
            $this->_errors[] = $error;
        }

        return $this;
    }

    /**
     * @return bool
     */
    public function _hasErrors(): bool
    {
        return !empty($this->_errors);
    }

    /**
     * Számítunk rá, hogy van getId() metódus. Ha nincs id mezője az entitásnak, írjuk felül a getId()-t
     * és adjunk vissza valami jellemzőt.
     *
     * @example return $this->firstname . ' ' . $this->lastname;
     *
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * Az id mixed mert nem zárjuk ki, hogy valahol szöveges lesz.
     *
     * @param mixed $id
     * @return RestEntity|RestEntityTrait
     */
    public function setId(mixed $id): self
    {
        $this->id = $id;
        return $this;
    }
}
