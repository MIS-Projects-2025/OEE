<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = DB::table('raw_data_tbl');
        $filters = ['ww', 'date', 'factory', 'productline', 'platform', 'model', 'package', 'status_code', 'machine', 'sub_code'];

        // APPLY MULTI-SELECT FILTERS
        foreach ($filters as $f) {
            if ($request->has($f) && !empty($request->input($f))) {
                $values = $request->input($f);
                if (is_array($values)) {
                    $query->whereIn($f, $values);
                } else {
                    $query->where($f, $values);
                }
            }
        }

        $base = clone $query;

        // LINE CHARTS
        $perMachineWW = $base->clone()->select('ww', 'machine', DB::raw('AVG(percentage) as percentage'))->groupBy('ww', 'machine')->get();
        $dailyMachine = $base->clone()->select('date', 'machine', DB::raw('AVG(percentage) as percentage'))->groupBy('date', 'machine')->get();

        // MACHINE STATUS CODE
        $machineStatus = $base->clone()
            ->select(
                'ww',
                'date',
                'status_code',
                DB::raw('AVG(percentage) as percentage'),
                DB::raw('AVG(occ) as occ')
            )
            ->groupBy('ww', 'date', 'status_code')
            ->orderBy('date')
            ->get();

        // STACKED BARS
        $weeklyDowntime = $base->clone()->select('ww', 'status_code', DB::raw('AVG(ww_percentage) as avg'))->groupBy('ww', 'status_code')->get();
        $platformPerformance = $base->clone()->select('platform', 'status_code', DB::raw('AVG(ww_percentage) as avg'))->groupBy('platform', 'status_code')->get();
        $modelDowntime = $base->clone()->select('model', 'status_code', DB::raw('AVG(percentage) as percentage'))->groupBy('model', 'status_code')->get();
        $subCodeDowntime = $base->clone()->select('ww', 'sub_code', DB::raw('AVG(percentage) as percentage'))->groupBy('ww', 'sub_code')->get();

        // DISTINCT FILTER VALUES FOR DROPDOWNS (after applied filters)
        $distinctFilters = [];
        foreach ($filters as $f) {
            $distinctFilters[$f] = DB::table('raw_data_tbl')->when($request->all(), function ($q) use ($request, $f) {
                // remove self from filter for dependent dropdowns
                foreach ($request->all() as $k => $v) {
                    if ($k != $f) {
                        $q->whereIn($k, is_array($v) ? $v : [$v]);
                    }
                }
                return $q;
            })->distinct()->pluck($f);
        }

        return Inertia::render('Dashboard', [
            'perMachineWW' => $perMachineWW,
            'dailyMachine' => $dailyMachine,
            'machineStatus' => $machineStatus,
            'weeklyDowntime' => $weeklyDowntime,
            'platformPerformance' => $platformPerformance,
            'modelDowntime' => $modelDowntime,
            'subCodeDowntime' => $subCodeDowntime,
            'filters' => $distinctFilters,
            'query' => $request->all()
        ]);
    }
}
