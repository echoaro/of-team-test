import type { ShiftReport } from '@/entities/shift-report';
import { formatMoney } from '@/shared/lib';
import { StatCard } from '@/shared/ui';

export function ShiftTotals({ report }: { report: ShiftReport }) {
    const best = report.shifts.find((shift) => shift.id === report.bestShiftId);

    return (
        <section>
            <div className="mb-3 flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                <h2 className="text-base font-semibold text-gray-900">
                    Total sales per shift
                </h2>
                <p className="text-sm text-gray-600">
                    Most profitable shift:{' '}
                    {best ? (
                        <strong className="font-semibold text-gray-900">
                            {best.name} ({best.hours})
                        </strong>
                    ) : (
                        'no sales yet'
                    )}
                </p>
            </div>
            <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                {report.shifts.map((shift) => (
                    <StatCard
                        key={shift.id}
                        label={shift.name}
                        hint={`${shift.hours} ${report.timezone}`}
                        value={formatMoney(shift.amount)}
                        highlighted={shift.id === report.bestShiftId}
                    />
                ))}
                <StatCard
                    label="All shifts"
                    hint={`Past ${report.period.days} days`}
                    value={formatMoney(report.total)}
                />
            </div>
        </section>
    );
}
