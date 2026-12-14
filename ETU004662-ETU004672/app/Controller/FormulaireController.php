<?php

declare(strict_types=1);

namespace App\Controller;

use App\Model\DepotModel;
use App\Model\LivreurModel;
use App\Model\MotoModel;
use App\Model\ZoneModel;
use flight\Engine;

class FormulaireController
{
    /** @var Engine<object> */
    private $app;
    /** @var MotoModel */
    private $motos;
    /** @var LivreurModel */
    private $livreurs;
    /** @var DepotModel */
    private $depots;
    /** @var ZoneModel */
    private $zones;

    /**
     * @param Engine<object> $app
     */
    public function __construct(
        Engine $app,
        MotoModel $motos,
        LivreurModel $livreurs,
        DepotModel $depots,
        ZoneModel $zones
    ) {
        $this->app = $app;
        $this->motos = $motos;
        $this->livreurs = $livreurs;
        $this->depots = $depots;
        $this->zones = $zones;
    }

    // GET /formulaire : affiche le formulaire
    public function index(): void
    {
        $this->app->render('formulaire', [
            'motos'    => $this->motos->findAll(),
            'livreurs' => $this->livreurs->findAll(),
            'depots'   => $this->depots->findAll(),
            'zones'    => $this->zones->findAll(),
        ]);
    }
}
