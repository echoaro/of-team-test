import type { ComponentProps } from 'react';

type Props = ComponentProps<'div'> & {
    highlighted?: boolean;
};

export function Card({ highlighted = false, className = '', ...props }: Props) {
    const border = highlighted
        ? 'border-gray-900 ring-1 ring-gray-900'
        : 'border-gray-200';

    return (
        <div
            className={`rounded-lg border bg-white shadow-sm ${border} ${className}`}
            {...props}
        />
    );
}
