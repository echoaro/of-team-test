import { Form } from '@inertiajs/react';
import { routes } from '@/shared/config';
import { Button, TextField } from '@/shared/ui';

export function LoginForm() {
    return (
        <Form action={routes.login} method="post" className="grid gap-4">
            {({ processing, errors }) => (
                <>
                    <TextField
                        id="email"
                        name="email"
                        type="email"
                        label="Email"
                        autoComplete="email"
                        required
                        autoFocus
                        error={errors.email}
                    />
                    <TextField
                        id="password"
                        name="password"
                        type="password"
                        label="Password"
                        autoComplete="current-password"
                        required
                        error={errors.password}
                    />
                    <Button
                        type="submit"
                        variant="primary"
                        className="mt-2 w-full"
                        disabled={processing}
                    >
                        Log in
                    </Button>
                </>
            )}
        </Form>
    );
}
