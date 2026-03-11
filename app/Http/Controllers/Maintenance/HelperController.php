<?php

namespace App\Http\Controllers\Maintenance;

use App\Http\Controllers\Controller;
use App\Services\DataTableService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class HelperController extends Controller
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
            'helper_tbl',
            [

                'conditions' => function ($query) {
                    return $query
                        ->OrderBy('date_created', 'DESC');
                },


                'searchColumns' => ['machine', 'package', 'factory', 'model', 'productline', 'platform'],
            ]
        );

        // FOR CSV EXPORTING
        if ($result instanceof \Symfony\Component\HttpFoundation\StreamedResponse) {
            return $result;
        }

        $existingMachines = DB::connection('mysql')
            ->table('helper_tbl')
            ->pluck('machine')
            ->toArray();

        $machines = DB::connection('server25')
            ->table('machine_list')
            ->select('machine_num', 'model', 'platform')
            ->whereNotNull('machine_num')
            ->where('machine_num', '!=', '')
            ->whereNotIn('machine_num', $existingMachines)
            ->whereNotIn('machine_num', ['N/A'])
            ->whereNotIn('machine_type', ['IONIZER', 'Air Ionizer', 'N/A', 'NON T&R', 'Granite', 'Microscope'])
            ->distinct()
            ->orderBy('machine_num')
            ->get();


        $packages = DB::connection('server25')
            ->table('package_list')
            ->select('package_type')
            ->distinct()
            ->orderBy('package_type', 'asc')
            ->get();



        return Inertia::render('Maintenance/Helper', [
            'tableData' => $result['data'],
            'machines' => $machines,
            'packages' => $packages,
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
            'machine' => 'required',
            'package' => 'required',
            'factory' => 'required',
            'model' => 'required',
            'productline' => 'required',
            'platform' => 'required',
        ]);

        DB::connection('mysql')->table('helper_tbl')->insert([
            'machine' => $validated['machine'],
            'package' => $validated['package'],
            'factory' => $validated['factory'],
            'model' => $validated['model'],
            'productline' => $validated['productline'],
            'platform' => $validated['platform'],
            'created_by' => session('emp_data')['emp_name'] ?? 'system',
        ]);

        return redirect()->route('helper.index')
            ->with('success', 'Helper added successfully.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'machine' => 'required',
            'package' => 'required',
            'factory' => 'required',
            'model' => 'required',
            'productline' => 'required',
            'platform' => 'required',
        ]);

        DB::connection('mysql')
            ->table('helper_tbl')
            ->where('id', $id)
            ->update([
                'machine' => $validated['machine'],
                'package' => $validated['package'],
                'factory' => $validated['factory'],
                'model' => $validated['model'],
                'productline' => $validated['productline'],
                'platform' => $validated['platform'],
                'updated_by' => session('emp_data')['emp_name'] ?? 'system',
            ]);

        return redirect()->route('helper.index')->with('success', 'Helper updated successfully.');
    }
}
