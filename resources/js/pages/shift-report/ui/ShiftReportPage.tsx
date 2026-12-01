import { Head, usePoll } from '@inertiajs/react';
import type { ShiftReport } from '@/entities/shift-report';
import { LogoutButton } from '@/features/logout';
import { formatDateRange } from '@/shared/lib';
import { CreatorSalesTable } from '@/widgets/creator-sales-table';
import { ShiftTotals } from '@/widgets/shift-totals';

const REFRESH_INTERVAL_MS = 30_000;

export function ShiftReportPage({ report }: { report: ShiftReport }) {
    usePoll(REFRESH_INTERVAL_MS, { only: ['report'] });

    return (
        <div className="min-h-screen bg-gray-50">
            <Head title="Shift sales" />
            <header className="border-b border-gray-200 bg-white">
                <div className="mx-auto flex max-w-5xl items-center justify-between gap-4 px-6 py-4">
                    <div>
                        <h1 className="text-xl font-semibold text-gray-900">
                            Shift sales
                        </h1>
                        <p className="mt-0.5 text-sm text-gray-500">
                            Past {report.period.days} days (
                            {formatDateRange(
                                report.period.from,
                                report.period.to,
                            )}
                            ), shift hours in {report.timezone}
                        </p>
                    </div>
                    <LogoutButton />
                </div>
            </header>
            <main className="mx-auto grid max-w-5xl gap-8 px-6 py-8">
                <ShiftTotals report={report} />
                <CreatorSalesTable report={report} />
            </main>
        </div>
    );
}
