const money = new Intl.NumberFormat('en-US', {
    style: 'currency',
    currency: 'USD',
});

const day = new Intl.DateTimeFormat('en-US', {
    month: 'short',
    day: 'numeric',
    timeZone: 'UTC',
});

export function formatMoney(cents: number): string {
    return money.format(cents / 100);
}

export function formatDateRange(from: string, to: string): string {
    const date = (value: string): Date => new Date(`${value}T00:00:00Z`);

    return `${day.format(date(from))} – ${day.format(date(to))}`;
}
