<?php

namespace App\Http\Controllers;

use App\Services\DashboardSummaryService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly DashboardSummaryService $summaryService) {}

    public function admin(): View
    {
        return view('admin.dashboard', $this->summaryService->ringkasan(sertakanGrafik: false));
    }

    public function manager(): View
    {
        return view('manager.dashboard', $this->summaryService->ringkasan(sertakanGrafik: true));
    }
}
