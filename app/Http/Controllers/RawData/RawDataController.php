<?php

namespace App\Http\Controllers\RawData;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\Shared\Date;
use Illuminate\Support\Facades\DB;
use App\Services\RawDataServices;
use App\Models\RawData;

class RawDataController extends Controller
{
    protected $rawdataService;

    public function __construct(RawDataServices $rawdataService)
    {
        $this->rawdataService = $rawdataService;
    }

    public function import(Request $request)
    {

        $ip = request()->ip();
        $host = gethostbyaddr($ip);

        set_time_limit(0);
        ini_set('memory_limit', '1024M');

        $request->validate([
            'file' => 'required|mimes:csv'
        ]);

        $rows = Excel::toArray([], $request->file('file'))[0];

        $insertData = [];

        foreach ($rows as $index => $row) {

            if ($index == 0) continue;
            if (count($row) < 14) continue;

            $date = $row[1];

            if (is_numeric($date)) {
                $date = Date::excelToDateTimeObject($date)->format('m/d/Y');
            } else {
                $date = date('m/d/Y', strtotime($date));
            }

            $insertData[] = [
                'ww' => $row[0],
                'date' => $date,
                'factory' => $row[2],
                'productline' => $row[3],
                'platform' => $row[4],
                'model' => $row[5],
                'package' => $row[6],
                'status_code' => $row[7],
                'machine' => $row[8],
                'sub_code' => $row[9],
                'percentage' => $row[10],
                'hours' => $row[11],
                'occ' => $row[12],
                'ww_percentage' => $row[13],
                'uploaded_ip' => $ip,
                'uploaded_host' => $host,
                'uploaded_by' => session('emp_data')['emp_name'] ?? null,
                'uploaded_date' => now(),

            ];
        }

        // chunk insert para hindi ma-overload ang DB
        foreach (array_chunk($insertData, 1000) as $chunk) {
            RawData::insert($chunk);
        }

        return back()->with('success', 'CSV Imported Successfully');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'ww' => 'required',
            'date' => 'required',
            'factory' => 'required',
            'productline' => 'required',
            'platform' => 'required',
            'model' => 'required',
            'package' => 'required',
            'status_code' => 'required',
            'machine' => 'required',
            'sub_code' => 'required',
            'percentage' => 'required',
            'hours' => 'required',
            'occ' => 'required',
            'ww_percentage' => 'required',

        ]);

        DB::connection('mysql')
            ->table('raw_data_tbl')
            ->where('id', $id)
            ->update([
                'ww' => $validated['ww'],
                'date' => $validated['date'],
                'factory' => $validated['factory'],
                'productline' => $validated['productline'],
                'platform' => $validated['platform'],
                'model' => $validated['model'],
                'package' => $validated['package'],
                'status_code' => $validated['status_code'],
                'machine' => $validated['machine'],
                'sub_code' => $validated['sub_code'],
                'percentage' => $validated['percentage'],
                'hours' => $validated['hours'],
                'occ' => $validated['occ'],
                'ww_percentage' => $validated['ww_percentage'],
                'updated_by' => session('emp_data')['emp_name'] ?? 'system',
            ]);

        return redirect()->route('raw_data.index')->with('success', 'Raw Data updated successfully.');
    }

    public function downloadTemplate()
    {
        try {
            $content = $this->rawdataService->generateTemplateCsv();

            return response($content)
                ->header('Content-Type', 'text/csv')
                ->header('Content-Disposition', 'attachment; filename="Raw_Data_template.csv"');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to download template: ' . $e->getMessage());
        }
    }
}
