<?php

namespace App\Http\Controllers;

use App\Actions\Subject\GetAvailableSubjects;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function index(GetAvailableSubjects $getAvailableSubjects): Response
    {
        return Inertia::render('Welcome', [
            'subjects' => $getAvailableSubjects->handle(),
        ]);
    }
}
