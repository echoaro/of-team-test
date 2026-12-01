import { router } from '@inertiajs/react';
import { routes } from '@/shared/config';
import { Button } from '@/shared/ui';

export function LogoutButton() {
    return (
        <Button type="button" onClick={() => router.post(routes.logout)}>
            Log out
        </Button>
    );
}
