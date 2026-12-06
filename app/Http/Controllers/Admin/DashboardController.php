<?php

declare(strict_types=1);

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StudioDataService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(private readonly StudioDataService $data) {}

    public function index(): View
    {
        $studios = $this->data->studios();
        $reservations = $this->data->reservations();
        $reports = $this->data->damageReports();
        $financial = $this->data->financialSummary();

        $activeReports = array_values(array_filter(
            $reports,
            fn (array $r): bool => in_array($r['status'], ['Dilaporkan', 'Diproses'], true)
        ));

        return view('admin.dashboard', [
            'studios' => $studios,
            'reservations' => array_slice($reservations, 0, 4),
            'activeReports' => array_slice($activeReports, 0, 2),
            'financial' => $financial,
            'activeAdminNav' => 'dashboard',
        ]);
    }
}
