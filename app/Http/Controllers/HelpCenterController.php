<?php

namespace App\Http\Controllers;

use App\Support\RoleHelpCenter;

class HelpCenterController extends Controller
{
    public function __invoke(RoleHelpCenter $helpCenter)
    {
        $payload = $helpCenter->buildForCurrentUser();
        abort_unless($payload, 404);

        return view('help-center.index', [
            'helpCenter' => $payload,
        ]);
    }
}
