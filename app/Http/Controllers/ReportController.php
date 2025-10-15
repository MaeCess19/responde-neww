<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IncidentReport;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    // Show reports for logged-in user
    public function myReports()
    {
        $reports = IncidentReport::where('user_id', Auth::id())
            ->orderBy('date_reported', 'desc')
            ->get();

        return view('myreports', compact('reports'));
    }
}
