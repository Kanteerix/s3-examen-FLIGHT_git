<?php

declare(strict_types=1);

namespace App\Model;

use flight\database\SimplePdo;
use PDO;

class DepotModel
{
    /** @var SimplePdo */
    private $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    /**
     * @return array<int,array<string,mixed>>
     */
    public function findAll(): array
    {
        $st = $this->db->prepare('SELECT * FROM depots ORDER BY nom');
        $st->execute();
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }
}
