<?php

class Tijdschema
{
    /** @var int|null ID van de Artiest */
    private ?int $id;

    /** @var string Naam van de Artiest */
    private string $podium_informatie;



    public function __contruct(?int $id, string $podium_informatie)
    {
        $this->id = $id;
        $this->podium_informatie = $podium_informatie;
    }

    public static function getAll(PDO $db): array
    {
        $stmt = $db->query("SELECT * FROM time_table");

        $tijdschemas = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $tijdschema = new Tijdschema(
                $row['id'],
                $row['podium_informatie'],
            );
            $tijdschemas[] = $tijdschema;
        }

        return $tijdschemas;
    }

    public function getId(): string
    {
        return $this->id;
    }

    public function getInfo(): string
    {
        return $this->podium_informatie;
    }

    public static function getPodium1(PDO $db): string
    {
        $stmt = $db->query("SELECT podium_informatie FROM time_table WHERE id = 2");

        $resultaat = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($resultaat) {
            return $resultaat['podium_informatie'];
        } else {
            return 'No podium informatie found';
        }

    }

    public static function getPodium2(PDO $db): string
    {
        $stmt = $db->query("SELECT podium_informatie FROM time_table WHERE id = 3");

        $resultaat = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($resultaat) {
            return $resultaat['podium_informatie'];
        } else {
            return 'No podium informatie found';
        }

    }

    public static function getPodium3(PDO $db): string
    {
        $stmt = $db->query("SELECT podium_informatie FROM time_table WHERE id = 4");

        $resultaat = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($resultaat) {
            return $resultaat['podium_informatie'];
        } else {
            return 'No podium informatie found';
        }

    }

}