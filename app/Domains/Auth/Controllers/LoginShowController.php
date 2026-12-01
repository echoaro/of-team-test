<?php

namespace App\Domains\Auth\Controllers;

use App\Http\Controllers\Controller;
use Inertia\Inertia;
use Inertia\Response;

final class LoginShowController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('login');
    }
}
