<?php

class Special_Guests
{
    /** @var int|null ID van de Special Guest */
    private ?int $id;

    /** @var string Naam van de Special Guest */
    private string $naam;

    /** @var string Plaatje van Special Guest */
    private string $image;


    public function __construct(?int $id, string $naam, string $image)
    {
        $this->id = $id;
        $this->naam = $naam;
        $this->image = $image;
    }

    public static function getAllGuests(PDO $db): array
    {
        $stmt = $db->query("SELECT * FROM special_guests");

        $special_guests = [];

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $special_guest = new Special_Guests(
                $row['id'],
                $row['naam'],
                $row['image'],
            );
            $special_guests[] = $special_guest;
        }

        return $special_guests;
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