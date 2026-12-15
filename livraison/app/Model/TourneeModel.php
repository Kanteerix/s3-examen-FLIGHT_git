<?php

declare(strict_types=1);

namespace App\Model;

use flight\database\SimplePdo;

class TourneeModel
{
    /** @var SimplePdo */
    private $db;

    public function __construct(SimplePdo $db)
    {
        $this->db = $db;
    }

    /**
     * Vrai si la moto OU le livreur a deja une tournee qui chevauche [debut, fin].
     */
    public function existeChevauchement(int $idMoto, int $idLivreur, string $debut, string $fin): bool
    {
        $st = $this->db->prepare(
            'SELECT COUNT(*) FROM tournee
             WHERE (id_moto = ? OR id_livreur = ?)
               AND date_debut < ? AND date_fin > ?'
        );
        $st->execute([$idMoto, $idLivreur, $fin, $debut]);
        return (int) $st->fetchColumn() > 0;
    }

    /**
     * @param array{id_moto:int,id_livreur:int,id_trajet:int,date_debut:string,date_fin:string,mt_recette:float,mt_carburant:float} $t
     */
    // public function inserer(array $t): void
    // {
    //     $st = $this->db->prepare(
    //         'INSERT INTO tournee (id_moto, id_livreur, id_trajet, date_debut, date_fin, mt_recette, mt_carburant)
    //          VALUES (:id_moto, :id_livreur, :id_trajet, :date_debut, :date_fin, :mt_recette, :mt_carburant)'
    //     );
    //     $st->execute($t);
    // }
}
