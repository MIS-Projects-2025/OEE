<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;

class RawDataServices
{
  public function generateTemplateCsv()
  {
    $headers = [
      'WW',
      'DATE',
      'FACTORY',
      'PL',
      'PLATFORM',
      'MODEL',
      'PACKAGE',
      'STATUS CODE',
      'EQP ID',
      'SUB CODE',
      'PERCENT',
      'HRS',
      'OCC',
      'WW%'
    ];

    $sampleData = [
      ['WW614', '06/14/2024', 'F5', 'PL99', 'G6L', 'MSOP', 'NVs', '14G6L', 'NVOQUAL', '3.5', '0.842', '19', '0.5', '0'],
      ['WW614', '06/14/2024', 'F5', 'PL99', 'G6L', 'MSOP', 'NVs', '14G6L', 'NVOQUAL', '3.5', '0.842', '19', '0.5', '1'],
      ['WW614', '06/14/2024', 'F5', 'PL99', 'G6L', 'MSOP', 'NVs', '14G6L', 'NVOQUAL', '3.5', '0.842', '19', '0.5', '2'],
      ['WW614', '06/14/2024', 'F5', 'PL99', 'G6L', 'MSOP', 'NVs', '14G6L', 'NVOQUAL', '3.5', '0.842', '19', '0.5', '1'],
      ['WW614', '06/14/2024', 'F5', 'PL99', 'G6L', 'MSOP', 'NVs', '14G6L', 'NVOQUAL', '3.5', '0.842', '19', '0.5', '5'],
    ];

    // Create CSV content
    $content = implode(',', $headers) . "\n";
    foreach ($sampleData as $row) {
      $content .= implode(',', array_map(function ($field) {
        return '"' . str_replace('"', '""', $field) . '"';
      }, $row)) . "\n";
    }

    return $content;
  }
}
