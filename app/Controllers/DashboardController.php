<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Livraison;

class DashboardController extends Controller
{
    public function index(): void
    {
        $user = Auth::requireLogin();

        if ($user['role'] !== 'responsable') {
            $this->redirect(Auth::dashboardPath($user['role']));
        }

        $livraison = new Livraison();

        $statsByStatus = $livraison->statsByStatus();
        $statsByZone   = $livraison->statsByZone();
        $last7Days     = $livraison->statsLast7Days();

        $labelsStatus = array_keys($statsByStatus);
        $dataStatus   = array_values($statsByStatus);

        $labelsZone = array_column($statsByZone, 'zone');
        $dataZone   = array_map('intval', array_column($statsByZone, 'total'));

        $labelsDays = array_keys($last7Days);
        $dataDays   = array_values($last7Days);

        $this->render('responsable/dashboard', [
            'title'        => 'Tableau de bord',
            'stats'        => $livraison->stats(),
            'livraisons'   => array_slice($livraison->all(), 0, 8),
            'retards'      => $livraison->late(),
            'chartStatus'  => json_encode(['labels' => $labelsStatus, 'data' => $dataStatus]),
            'chartZone'    => json_encode(['labels' => $labelsZone,  'data' => $dataZone]),
            'chartDays'    => json_encode(['labels' => $labelsDays,  'data' => $dataDays]),
        ]);
    }
}
