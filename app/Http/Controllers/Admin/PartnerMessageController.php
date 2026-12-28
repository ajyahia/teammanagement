<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PartnerProject;
use Illuminate\Http\Request;

class PartnerMessageController extends Controller
{
    public function index(Request $request)
    {
        return app(AdminMessageController::class)->renderInbox(
            'partner',
            (int) $request->query('project'),
            'partner'
        );
    }

    public function show(PartnerProject $project)
    {
        return app(AdminMessageController::class)->renderInbox('partner', $project->id, 'all');
    }
}
