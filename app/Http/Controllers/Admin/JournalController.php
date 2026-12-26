<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JournalActivite;

class JournalController extends Controller
{
    public function index()
    {
        $entrees = JournalActivite::with('user')->latest()->latest('id')->paginate(20);

        return view('admin.journal.index', compact('entrees'));
    }
}
