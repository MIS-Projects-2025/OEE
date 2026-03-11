<?php

namespace App\Imports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class RawDataImport implements ToCollection
{
    public function collection(Collection $rows)
    {
        $insertData = [];

        foreach ($rows as $index => $row) {

            // skip header row
            if ($index === 0) {
                continue;
            }

            // skip empty rows
            if ($row->filter()->isEmpty()) {
                continue;
            }

            // make sure row has at least 14 columns
            $row = collect($row);
            if ($row->filter()->isEmpty()) continue;
            if ($row->count() < 14) continue;

            $insertData[] = [
                'ww' => $row[0],
                'date' => $row[1],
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
                'uploaded_date' => now(),
            ];
        }

        if (!empty($insertData)) {
            DB::table('raw_data_tbl')->insert($insertData);
        }
    }
}
