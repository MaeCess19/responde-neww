<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IncidentReport;

class DashboardController extends Controller
{
    /**
     * Default user dashboard (citizen).
     */
    public function index()
    {
        // Show only reports made by the logged-in user
        $reports = IncidentReport::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard', compact('reports'));

        try {
            
       $reports = IncidentReport::where('user_id', auth()->id())
           ->orderBy('created_at', 'desc')
           ->get();
   } catch (\Exception $e) {
       dd($e->getMessage());
   }
    }

    /**
     * Admin dashboard.
     */
    public function admin()
    {
        // Admin can see all reports
        $reports = IncidentReport::orderBy('created_at', 'desc')->get();

        return view('admin.dashboard', compact('reports'));
    }

    /**
     * Responder dashboard.
     */
    public function responder()
    {
        // Responder will later see only assigned incidents
        $reports = IncidentReport::orderBy('created_at', 'desc')->get();

        return view('responders.dashboard', compact('reports'));
    }
}