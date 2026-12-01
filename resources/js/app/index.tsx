import { createInertiaApp } from '@inertiajs/react';
import type { ResolvedComponent } from '@inertiajs/react';
import { LoginPage } from '@/pages/login';
import { ShiftReportPage } from '@/pages/shift-report';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

const pages: Record<string, ResolvedComponent> = {
    login: LoginPage,
    'shift-report': ShiftReportPage,
};

void createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: (name) => pages[name],
    strictMode: true,
});
