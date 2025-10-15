<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\IncidentReport;
use Illuminate\Http\Request;

class RegularUserController extends Controller
{
    public function index()
    {
        $users = User::orderBy('name')->get();
        return view('user-selection', compact('users'));
    }

    public function userReports($userId)
    {
        $user = User::findOrFail($userId);
        $reports = IncidentReport::where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
        
        return view('user-reports', compact('user', 'reports'));
    }
}