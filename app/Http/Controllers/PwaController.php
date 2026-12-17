<?php

namespace App\Http\Controllers;

use App\Support\Pwa;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class PwaController extends Controller
{
    public function manifest(): JsonResponse
    {
        return response()->json(Pwa::manifestJson());
    }

    public function offline(): View
    {
        return view('modules.laravelpwa.offline');
    }
}
