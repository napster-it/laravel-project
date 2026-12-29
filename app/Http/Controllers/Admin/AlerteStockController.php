<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\StockService;

class AlerteStockController extends Controller
{
    public function index(StockService $stock)
    {
        return view('admin.stock.alertes', [
            'stockFaible' => $stock->stockFaible(),
            'lots'        => $stock->lotsProchesPeremption(),
        ]);
    }
}