<?php

namespace App\Domains\ShiftReport\Controllers;

use App\Domains\Creator\Models\Creator;
use App\Domains\ShiftReport\Actions\GetShiftSalesReport;
use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

final class ShiftReportShowController extends Controller
{
    public function __construct(
        private readonly GetShiftSalesReport $getShiftSalesReport,
    ) {}

    public function __invoke(): Response
    {
        $creators = Creator::query()
            ->select(['id', 'name', 'is_connected'])
            ->orderBy('name')
            ->get();

        return Inertia::render('shift-report', [
            'report' => ($this->getShiftSalesReport)($creators),
        ]);
    }
}
