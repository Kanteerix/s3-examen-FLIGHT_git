<?php

declare(strict_types=1);

namespace App\Model;

use flight\database\SimplePdo;
use PDO;

class TrajetModel
{
    /** @var SimplePdo */
    private $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    /**
     * Trajet (distance connue) pour un depot et une zone, ou null.
     *
     * @return array<string,mixed>|null
     */
    public function findByDepotZone(int $idDepot, int $idZone): ?array
    {
        $st = $this->db->prepare('SELECT * FROM trajets WHERE id_depot = ? AND id_zone = ?');
        $st->execute([$idDepot, $idZone]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        return $row === false ? null : $row;
    }
}
