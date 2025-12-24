<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\FromCollection;
use Illuminate\Support\Collection;

class SampleCustomerExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return new Collection([
            [
                'first_name' => 'John',
                'last_name' => 'Doe',
                'email' => 'john@example.com',
                'company' => 'Example Corp',
                'status' => 'active'
            ]
        ]);
    }

    public function headings(): array
    {
        return [
            'first_name',
            'last_name',
            'email',
            'company',
            'status'
        ];
    }
}
