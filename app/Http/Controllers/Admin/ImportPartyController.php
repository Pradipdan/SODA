<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Party;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ImportPartyController extends Controller
{
    /**
     * Display the import party form.
     */
    public function index()
    {
        return view('content.utility.import-party');
    }

    /**
     * Import parties from CSV/Excel file.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,xlsx,xls|max:2048',
        ]);

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();

        try {
            if ($extension === 'csv') {
                $this->importFromCsv($file);
            } else {
                // For Excel files, would need Laravel Excel package
                return redirect()->route('import-party.index')
                    ->with('error', 'Excel import requires Laravel Excel package. Please use CSV format.');
            }

            return redirect()->route('import-party.index')
                ->with('success', 'Parties imported successfully.');
        } catch (\Exception $e) {
            return redirect()->route('import-party.index')
                ->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Import from CSV file.
     */
    private function importFromCsv($file)
    {
        $csvData = array_map('str_getcsv', file($file->getRealPath()));
        $header = array_shift($csvData); // Remove header row

        foreach ($csvData as $row) {
            if (count($row) < 3) continue; // Skip invalid rows

            $data = [
                'party_code' => $row[0] ?? null,
                'party_name' => $row[1] ?? null,
                'phone' => $row[2] ?? null,
                'city' => $row[3] ?? null,
                'opening_balance' => $row[4] ?? 0,
            ];

            // Validate and create
            $validator = Validator::make($data, [
                'party_code' => 'required|string|unique:parties',
                'party_name' => 'required|string',
            ]);

            if (!$validator->fails()) {
                Party::create($data);
            }
        }
    }

    /**
     * Download sample CSV file.
     */
    public function downloadSample()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="party_import_sample.csv"',
        ];

        $columns = ['party_code', 'party_name', 'phone', 'city', 'opening_balance'];
        $sampleData = [
            ['P001', 'Sample Party 1', '1234567890', 'Mumbai', '10000'],
            ['P002', 'Sample Party 2', '0987654321', 'Delhi', '5000'],
        ];

        $callback = function() use ($columns, $sampleData) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            foreach ($sampleData as $row) {
                fputcsv($file, $row);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
