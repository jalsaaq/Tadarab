<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trainee;

/**
 * Public trainee directory listing.
 */
class TraineeController extends Controller
{
    public function index()
    {
        $trainees = Trainee::query()
            ->with(['department', 'mentor', 'supervisor'])
            ->latest()
            ->paginate(25);

        return view('trainees.index', compact('trainees'));
    }
}