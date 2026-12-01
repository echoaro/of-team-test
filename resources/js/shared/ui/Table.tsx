import type { ComponentProps } from 'react';

type CellProps = {
    numeric?: boolean;
};

export function Table(props: ComponentProps<'table'>) {
    return <table className="w-full text-sm" {...props} />;
}

export function Th({ numeric, ...props }: ComponentProps<'th'> & CellProps) {
    const align = numeric ? 'text-right' : 'text-left';

    return (
        <th
            className={`bg-gray-50 px-5 py-3 text-xs font-medium tracking-wide whitespace-nowrap text-gray-500 uppercase ${align}`}
            {...props}
        />
    );
}

export function Td({
    numeric,
    className = '',
    ...props
}: ComponentProps<'td'> & CellProps) {
    const align = numeric ? 'text-right tabular-nums' : 'text-left';

    return (
        <td
            className={`border-t border-gray-200 px-5 py-3 whitespace-nowrap ${align} ${className}`}
            {...props}
        />
    );
}
