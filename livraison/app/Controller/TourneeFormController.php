<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\DepotModel;
use App\Model\LivreurModel;
use App\Model\MotoModel;
use App\Model\ZoneModel;
use flight\Engine;

class TourneeFormController
{
    private $app;
    private $motos;
    private $livreurs;
    private $depots;
    private $zones;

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

    // GET /tourneeForm : affiche le formulaire
    public function index(): void
    {
        $this->app->render('tourneeForm', [
            'motos'    => $this->motos->findAll(),
            'livreurs' => $this->livreurs->findAll(),
            'depots'   => $this->depots->findAll(),
            'zones'    => $this->zones->findAll(),
        ]);
    }
}
