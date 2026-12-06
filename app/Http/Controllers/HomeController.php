<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\StudioDataService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(private readonly StudioDataService $data) {}

    public function index(): View
    {
        return view('home', [
            'studios' => $this->data->studios(),
            'customer' => $this->data->currentCustomer(),
            'activeNav' => 'home',
        ]);
    }
}
