<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IncidentReport;
use Illuminate\Support\Facades\Auth;

class IncidentReportController extends Controller
{
    // Show form to create a report
    public function create()
    {
        return view('report.create');
    }

    // Store new report
    public function store(Request $request)
    {
        $request->validate([
            'report_id' => 'required|unique:incidents,report_id',
            'incident_type' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'status' => 'required|string|max:50',
        ]);

        IncidentReport::create([
    'reference_code' => $request->reference_code,
    'title' => $request->title,
    'description' => $request->description,
    'incident_type' => $request->incident_type,
    'location' => $request->location,
    'status' => $request->status,
    'user_id' => auth()->id(), // link to logged-in user
    // created_at will be set automatically
]);


        return redirect()->route('myreports')->with('success', 'Incident report submitted.');
    }
}
