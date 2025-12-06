<?php

class Artiesten
{
    /** @var int|null ID van de Artiest */
    private ?int $id;

    /** @var string Naam van de Artiest */
    private string $naam;

    /** @var string Plaatje van Artiest */
    private string $image;


    public function __construct(?int $id, string $naam, string $image)
    {
        $this->id = $id;
        $this->naam = $naam;
        $this->image = $image;
    }

    public static function getAllArtiesten(PDO $db): array
    {
        $stmt = $db->query("SELECT * FROM artiesten");

        $artiesten = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $artiest = new Artiesten(
                $row['id'],
                $row['naam'],
                $row['image'],
            );
            $artiesten[] = $artiest;
        }

        return $artiesten;
    }

    public function getNaam(): string
    {
        return $this->naam;
    }

    public function getImage(): string
    {
        return $this->image;
    }
}