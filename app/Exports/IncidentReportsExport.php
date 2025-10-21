<?php

namespace App\Exports;

use App\Models\IncidentReport;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\Exportable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IncidentReportsExport implements FromView
{
    use Exportable;

    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function view(): View
    {
        $query = IncidentReport::query();

        // Optional filters
        if ($this->request->month) {
            $query->whereMonth('created_at', $this->request->month);
        }

        if ($this->request->incident_type) {
            $query->where('incident_type', $this->request->incident_type);
        }

        if ($this->request->search) {
            $query->where(function ($q) {
                $q->where('title', 'like', '%' . $this->request->search . '%')
                  ->orWhere('description', 'like', '%' . $this->request->search . '%')
                  ->orWhere('location', 'like', '%' . $this->request->search . '%');
            });
        }

        $reports = $query->where('user_id', Auth::id())->latest()->get();

        return view('exports.myreports', compact('reports'));
    }
}
