<?php

namespace App\Http\Controllers;

use App\Models\GeneratedPaper;

class HistoryController extends Controller
{
    public function index()
    {
        $papers = GeneratedPaper::with(['subject', 'chapters'])
            ->withCount('questions')
            ->orderByDesc('id')
            ->get();

        return view('history.index', compact('papers'));
    }
}