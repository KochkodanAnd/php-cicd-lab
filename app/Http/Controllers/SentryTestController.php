<?php

namespace App\Http\Controllers;

use RuntimeException;

class SentryTestController extends Controller
{
    public function __invoke()
    {
        abort_unless(app()->isLocal(), 404);

        throw new RuntimeException('Laboratory 9 - Warehouse HTTP test exception');
    }
}
