<?php

namespace App\Http\Controllers\Responder;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\IncidentReport;
use Illuminate\Http\Request;

class ResponderUserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->get();
        return view('responders.user-selection', compact('users'));
    }

    public function userReports($userId)
    {
        $user = User::findOrFail($userId);
        $reports = IncidentReport::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('responders.user-reports', compact('user', 'reports'));
    }

    public function assignIncident($userId)
    {
        $user = User::findOrFail($userId);
        $incidents = IncidentReport::where('status', 'Pending')
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('responders.assign-incident', compact('user', 'incidents'));
    }
}