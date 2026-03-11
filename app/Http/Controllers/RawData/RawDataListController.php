<?php

namespace App\Http\Controllers\RawData;

use App\Http\Controllers\Controller;
use App\Services\DataTableService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Barryvdh\DomPDF\Facade\Pdf;

class RawDataListController extends Controller
{
    protected $datatable;
    protected $datatable1;

    public function __construct(DataTableService $datatable)
    {
        $this->datatable = $datatable;
    }


    public function index(Request $request)
    {
        $result = $this->datatable->handle(
            $request,
            'mysql',
            'raw_data_tbl',
            [
                'conditions' => function ($query) {
                    return $query->orderBy('id', 'desc');
                },
                'searchColumns' => ['ww', 'date', 'factory', 'productline', 'platform', 'model', 'package'],
            ]
        );

        // FOR CSV EXPORTING
        if ($result instanceof \Symfony\Component\HttpFoundation\StreamedResponse) {
            return $result;
        }

        return Inertia::render('RawData/RawData', [
            'tableData' => $result['data'],
            'tableFilters' => $request->only([
                'search',
                'perPage',
                'sortBy',
                'sortDirection',
                'start',
                'end',
                'dropdownSearchValue',
                'dropdownFields',
            ]),
        ]);
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'productline' => 'nullable|string|max:255',
            'status' => 'nullable|string|max:255',
            'remarks' => 'nullable|string|max:255',
        ]);

        // 🔹 Get IP of the user who performed the update
        $ip = $request->ip();

        // 🔹 Attempt to get hostname (may chance na hindi ma-resolve)
        $host = gethostbyaddr($ip);

        // 🔹 Add audit fields
        $validated['updated_by'] = session('emp_data')['emp_name'] ?? 'Unknown User';
        $validated['updated_date'] = Carbon::now();
        $validated['updated_ip'] = $ip;       // save IP
        $validated['updated_host'] = $host;   // save Hostname

        // 🔹 Perform update
        DB::connection('mysql')->table('raw_data_tbl')
            ->where('id', $id)
            ->update($validated);

        return redirect()->back()->with('success', 'Record updated successfully.');
    }


    public function pivot(Request $request)
    {
        $uploaded_date = $request->get('date');

        $data = DB::table('raw_data_tbl')
            ->select('productline', 'status', DB::raw('COUNT(lot_id) as total_lots'))
            ->whereDate('uploaded_date', $uploaded_date)
            ->groupBy('productline', 'status')
            ->orderBy('productline')
            ->get();

        return inertia('Reject/PivotResult', [
            'data' => $data,
            'uploaded_date' => $uploaded_date
        ]);
    }

    public function pivotPdf($date)
    {
        $data = DB::connection('mysql')
            ->table('raw_data_tbl')
            ->select('productline', 'status', DB::raw('COUNT(lot_id) as total_lots'))
            ->whereDate('uploaded_date', $date)
            ->groupBy('productline', 'status')
            ->get();

        $pdf = Pdf::loadView('pdf.pivot', [
            'data' => $data,
            'uploaded_date' => $date
        ]);

        return $pdf->stream("Pivot_Result_{$date}.pdf"); // view in browser
        // or ->download("Pivot_Result_{$date}.pdf"); // to download
    }
}
