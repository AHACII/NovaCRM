<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\RapportService;

class RapportController extends Controller
{
    protected RapportService $rapportService;

    public function __construct(RapportService $rapportService)
    {
        $this->rapportService = $rapportService;
    }

    public function dashboard()
    {
        return response()->json(
            $this->rapportService->dashboard()
        );
    }

    public function exportPdf(string $type)
    {
        return $this->rapportService->exportPdf($type);
    }

    public function exportExcel(string $type)
    {
        return $this->rapportService->exportExcel($type);
    }

    public function revenusParMois()
    {
        return response()->json(
            $this->rapportService->revenusParMois()
        );
    }

    public function abonnementsParType()
    {
        return response()->json(
            $this->rapportService->abonnementsParType()
        );
    }

    public function renouvellementsParMois()
    {
        return response()->json(
            $this->rapportService->renouvellementsParMois()
        );
    }

    public function modesPaiement()
    {
        return response()->json(
            $this->rapportService->modesPaiement()
        );
    }
}