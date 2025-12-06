<?php

class Snacks
{
    /** @var int|null ID van de Snacks */
    private ?int $id;

    /** @var string Naam van de Snacks */
    private string $naam;

    /** @var string Prijs van Snacks */
    private string $prijs;

    /** @var string Snack Afbeelding */
    private string $afbeelding;

    public function __construct(?int $id, string $naam, string $prijs, string $afbeelding)
    {
        $this->id = $id;
        $this->naam = $naam;
        $this->prijs = $prijs;
        $this->afbeelding = $afbeelding;
    }

    public static function getAllSnacks(PDO $db): array
    {
        $stmt = $db->query("SELECT * FROM snack");

        $snacks = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $snack = new Snacks(
                $row['id'],
                $row['naam'],
                $row['prijs'],
                $row['afbeelding']
            );
            $snacks[] = $snack;
        }

        return $snacks;
    }

    public function getNaam(): string
    {
        return $this->naam;
    }

    public function getPrijs(): string
    {
        return $this->prijs;
    }

    public function getAfbeelding(): string
    {
        return $this->afbeelding;
    }
}