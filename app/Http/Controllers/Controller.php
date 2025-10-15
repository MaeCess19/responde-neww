<?php

namespace App\Http\Controllers;

abstract class Controller
{
    public function index()
{
    $reports = IncidentReport::orderBy('created_at', 'desc')->get();
    return view('admin.reports.index', compact('reports'));
}

}
