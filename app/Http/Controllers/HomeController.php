<?php

namespace App\Http\Controllers;

use App\Services\ProductCatalogService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly ProductCatalogService $catalogService
    ) {}

    public function index(): View
    {
        $data = $this->catalogService->getHomepageData();

        return view('home.index', $data);
    }
}
