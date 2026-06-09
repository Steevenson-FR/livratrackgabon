<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\Controller;
use App\Models\Client;
use App\Models\Livraison;
use App\Models\Livreur;

class ExportController extends Controller
{
    private function getFilters(): array
    {
        return [
            'q'         => trim($_GET['q'] ?? ''),
            'statut'    => trim($_GET['statut'] ?? ''),
            'zone'      => trim($_GET['zone'] ?? ''),
            'date_from' => trim($_GET['date_from'] ?? ''),
            'date_to'   => trim($_GET['date_to'] ?? ''),
        ];
    }

    public function exportCsv(): void
    {
        Auth::requireRole(['responsable']);

        $livraisons = (new Livraison())->all($this->getFilters());

        $filename = 'livraisons_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');

        $out = fopen('php://output', 'w');

        // BOM UTF-8 pour Excel
        fprintf($out, chr(0xEF) . chr(0xBB) . chr(0xBF));

        fputcsv($out, [
            'N° Suivi', 'Client', 'Livreur', 'Zone', 'Date Envoi',
            'Date Livraison', 'Statut', 'Description Colis'
        ], ';');

        foreach ($livraisons as $l) {
            fputcsv($out, [
                $l['numero_suivi'],
                $l['client_nom']  ?? '',
                $l['livreur_nom'] ?? '',
                $l['zone']        ?? '',
                $l['date_envoi'],
                $l['date_livraison'] ?? '',
                $l['statut'],
                $l['colis_desc'],
            ], ';');
        }

        fclose($out);
        exit;
    }

    public function exportPdf(): void
    {
        Auth::requireRole(['responsable']);

        $livraisons = (new Livraison())->all($this->getFilters());
        $filters    = $this->getFilters();

        $this->renderPrint('responsable/livraisons-print', [
            'title'      => 'Export Livraisons',
            'livraisons' => $livraisons,
            'filters'    => $filters,
            'generated'  => date('d/m/Y H:i'),
        ]);
    }

    // Rendu sans layout principal (page autonome)
    private function renderPrint(string $view, array $data = []): void
    {
        extract($data);
        $viewPath = APP_PATH . '/views/' . $view . '.php';
        require $viewPath;
        exit;
    }
}
