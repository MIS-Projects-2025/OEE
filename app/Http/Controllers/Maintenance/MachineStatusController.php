<?php

namespace App\Http\Controllers\Maintenance;

use App\Http\Controllers\Controller;
use App\Services\DataTableService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class MachineStatusController extends Controller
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
            'machine_status',
            [

                'conditions' => function ($query) {
                    return $query
                        ->OrderBy('date_created', 'DESC');
                },


                'searchColumns' => ['status_code', 'sub_code'],
            ]
        );

        // FOR CSV EXPORTING
        if ($result instanceof \Symfony\Component\HttpFoundation\StreamedResponse) {
            return $result;
        }

        return Inertia::render('Maintenance/MachineStatus', [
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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'status_code' => 'required',
            'sub_code' => 'required',
        ]);

        DB::connection('mysql')->table('machine_status')->insert([
            'status_code' => $validated['status_code'],
            'sub_code' => $validated['sub_code'],
            'created_by' => session('emp_data')['emp_name'] ?? 'system',
        ]);

        return redirect()->route('machine.status.index')
            ->with('success', 'Machine Status added successfully.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'status_code' => 'required',
            'sub_code' => 'required',
        ]);

        DB::connection('mysql')
            ->table('machine_status')
            ->where('id', $id)
            ->update([
                'status_code' => $validated['status_code'],
                'sub_code' => $validated['sub_code'],
                'updated_by' => session('emp_data')['emp_name'] ?? 'system',
            ]);

        return redirect()->route('machine.status.index')->with('success', 'Machine Status updated successfully.');
    }
}
