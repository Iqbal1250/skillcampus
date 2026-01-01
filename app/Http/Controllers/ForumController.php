<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Forum;

class ForumController extends Controller
{
    public function index()
    {
        // Ambil semua pesan forum terbaru, urutkan terbaru ke atas
        $forums = Forum::with('user')
            ->orderBy('timestamp', 'desc')
            ->get();

        return view('forum.index', compact('forums'));
    }
}
