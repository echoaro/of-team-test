import type { ComponentProps } from 'react';

type Props = ComponentProps<'button'> & {
    variant?: 'primary' | 'secondary';
};

const variants = {
    primary: 'bg-gray-900 text-white hover:bg-gray-700',
    secondary: 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50',
};

export function Button({
    variant = 'secondary',
    className = '',
    ...props
}: Props) {
    return (
        <button
            className={`shrink-0 rounded-md px-4 py-2 text-sm font-medium whitespace-nowrap shadow-sm transition-colors disabled:opacity-50 ${variants[variant]} ${className}`}
            {...props}
        />
    );
}
