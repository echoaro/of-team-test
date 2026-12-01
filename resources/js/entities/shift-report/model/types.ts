export type ShiftTotal = {
    id: number;
    name: string;
    hours: string;
    amount: number;
};

export type CreatorSales = {
    id: number;
    name: string;
    shifts: { shiftId: number; amount: number }[];
    total: number;
};

export type ShiftReport = {
    period: {
        from: string;
        to: string;
        days: number;
    };
    timezone: string;
    shifts: ShiftTotal[];
    bestShiftId: number | null;
    total: number;
    creators: CreatorSales[];
};
