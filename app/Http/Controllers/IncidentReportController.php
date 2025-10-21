<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IncidentReport;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class IncidentReportController extends Controller
{
    /**
     * Show the "Create Incident Report" page.
     */
    public function create()
    {
        return view('report.create');
    }

    /**
     * Store a new incident report.
     */
    public function store(Request $request)
    {
        // Validate form inputs
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'incident_type' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'landmark_photos.*' => 'image|mimes:jpg,jpeg,png|max:2048',
            'proof_photos.*' => 'image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Generate unique reference code
        $referenceCode = 'INC-' . strtoupper(Str::random(8));

        // Create report record
        $report = new IncidentReport();
        $report->reference_code = $referenceCode;
        $report->title = $validated['title'];
        $report->description = $validated['description'];
        $report->incident_type = $validated['incident_type'];
        $report->location = $validated['location'];
        $report->status = 'Pending';
        $report->user_id = auth()->id();
        
        // Handle photo uploads BEFORE first save
        if ($request->hasFile('landmark_photos')) {
            $landmarkPaths = [];
            foreach ($request->file('landmark_photos') as $file) {
                $path = $file->store('public/landmark_photos');
                $landmarkPaths[] = basename($path);
            }
            $report->landmark_photos = json_encode($landmarkPaths);
        }

        if ($request->hasFile('proof_photos')) {
            $proofPaths = [];
            foreach ($request->file('proof_photos') as $file) {
                $path = $file->store('public/proof_photos');
                $proofPaths[] = basename($path);
            }
            $report->proof_photos = json_encode($proofPaths);
        }

        // Save only once
        $report->save();

        return redirect()->route('myreports')->with('success', 'Incident report submitted successfully!');
    }

    /**
     * Show "My Reports" page.
     */
    public function myReports(Request $request)
    {
        $query = IncidentReport::where('user_id', auth()->id());

        // Apply filters
        if ($request->filled('month')) {
            $query->whereMonth('created_at', $request->month);
        }

        if ($request->filled('keyword')) {
            $query->where('location', 'like', '%' . $request->keyword . '%');
        }

        if ($request->filled('incident_type')) {
            $query->where('incident_type', $request->incident_type);
        }

        $reports = $query->latest('created_at')->get();

        return view('myreports', compact('reports'));
    }

    /**
     * Export reports to Excel.
     */
    public function exportExcel()
    {
        $data = IncidentReport::where('user_id', auth()->id())->get()->toArray();

        return Excel::create('My_Incident_Reports', function ($excel) use ($data) {
            $excel->sheet('Reports', function ($sheet) use ($data) {
                $sheet->fromArray($data);
            });
        })->download('xls');
    }
}