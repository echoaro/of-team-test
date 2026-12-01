import { Card } from './Card';

type Props = {
    label: string;
    hint: string;
    value: string;
    highlighted?: boolean;
};

export function StatCard({ label, hint, value, highlighted = false }: Props) {
    return (
        <Card highlighted={highlighted} className="p-5">
            <p className="text-sm font-medium text-gray-900">{label}</p>
            <p className="text-sm text-gray-500">{hint}</p>
            <p className="mt-4 text-2xl font-semibold tracking-tight text-gray-900 tabular-nums">
                {value}
            </p>
        </Card>
    );
}
