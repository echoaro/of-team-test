import type { ShiftReport } from '@/entities/shift-report';
import { formatMoney } from '@/shared/lib';
import { Card, Table, Td, Th } from '@/shared/ui';

export function CreatorSalesTable({ report }: { report: ShiftReport }) {
    return (
        <Card className="overflow-hidden">
            <div className="border-b border-gray-200 px-5 py-4">
                <h2 className="text-base font-semibold text-gray-900">
                    Sales per model per shift
                </h2>
            </div>
            <div className="overflow-x-auto">
                <Table>
                    <thead>
                        <tr>
                            <Th>Model</Th>
                            {report.shifts.map((shift) => (
                                <Th key={shift.id} numeric>
                                    {shift.name}
                                </Th>
                            ))}
                            <Th numeric>Total</Th>
                        </tr>
                    </thead>
                    <tbody>
                        {report.creators.length === 0 && (
                            <tr>
                                <Td
                                    colSpan={report.shifts.length + 2}
                                    className="py-8 text-center text-gray-500"
                                >
                                    No models yet.
                                </Td>
                            </tr>
                        )}
                        {report.creators.map((creator) => (
                            <tr key={creator.id} className="hover:bg-gray-50">
                                <Td className="font-medium text-gray-900">
                                    {creator.name}
                                </Td>
                                {creator.shifts.map((cell) => (
                                    <Td
                                        key={cell.shiftId}
                                        numeric
                                        className="text-gray-700"
                                    >
                                        {formatMoney(cell.amount)}
                                    </Td>
                                ))}
                                <Td
                                    numeric
                                    className="font-semibold text-gray-900"
                                >
                                    {formatMoney(creator.total)}
                                </Td>
                            </tr>
                        ))}
                    </tbody>
                </Table>
            </div>
        </Card>
    );
}
