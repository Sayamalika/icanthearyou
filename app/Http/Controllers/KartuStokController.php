<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;

class KartuStokController extends Controller
{
    public function index(): View
    {
        $data =DB::select(
            "SELECT*
            from v_kartu_stok"
        );
        return view('kartu-stok.index', compact('data'));
    }
}
