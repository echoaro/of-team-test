import type { ComponentProps } from 'react';

type Props = ComponentProps<'input'> & {
    id: string;
    label: string;
    error?: string;
};

export function TextField({ id, label, error, ...props }: Props) {
    return (
        <div className="grid gap-1.5">
            <label htmlFor={id} className="text-sm font-medium text-gray-700">
                {label}
            </label>
            <input
                id={id}
                className="w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-gray-900 focus:ring-1 focus:ring-gray-900 focus:outline-none"
                {...props}
            />
            {error && <p className="text-sm text-red-600">{error}</p>}
        </div>
    );
}
