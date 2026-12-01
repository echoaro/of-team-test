import { Head } from '@inertiajs/react';
import { LoginForm } from '@/features/login';
import { Card } from '@/shared/ui';

export function LoginPage() {
    return (
        <main className="flex min-h-screen items-center justify-center bg-gray-50 p-6">
            <Head title="Log in" />
            <Card className="w-full max-w-sm p-8">
                <h1 className="text-xl font-semibold text-gray-900">Log in</h1>
                <p className="mt-1 mb-6 text-sm text-gray-500">
                    Shift sales report
                </p>
                <LoginForm />
            </Card>
        </main>
    );
}
