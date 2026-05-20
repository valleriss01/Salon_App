<?php

namespace App\Exports;

use App\Models\Master;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class EarningsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    protected $startDate;
    protected $endDate;

    public function __construct($startDate, $endDate)
    {
        $this->startDate = $startDate;
        $this->endDate = $endDate;
    }

    public function collection()
    {
        $masters = Master::with('user')->get();
        
        $data = [];
        foreach ($masters as $master) {
            $earnings = $master->getEarnings($this->startDate, $this->endDate);
            $data[] = (object) [
                'name' => $master->user->name,
                'earnings' => $earnings,
            ];
        }
        
        usort($data, fn($a, $b) => $b->earnings <=> $a->earnings);
        
        return collect($data);
    }

    public function headings(): array
    {
        return [
            '№',
            'Мастер',
            'Доход (₽)',
        ];
    }

    public function map($row): array
    {
        static $index = 0;
        $index++;
        
        return [
            $index,
            $row->name,
            $row->earnings ?? 0,
        ];
    }
}