<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\StockLog;

class StockLogApiController extends Controller
{
    public function index()
    {
        return response()->json(['data' => StockLog::with('book:id,title')->latest('id')->get()]);
    }
}
