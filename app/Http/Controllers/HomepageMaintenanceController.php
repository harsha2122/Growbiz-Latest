<?php

namespace App\Http\Controllers;

use App\Support\HomepageMaintenance;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class HomepageMaintenanceController extends Controller
{
    public function index(Request $request): View
    {
        abort_unless($request->user()?->isSuperUser(), 403);

        return view('homepage-maintenance', ['enabled' => HomepageMaintenance::enabled()]);
    }

    public function update(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->isSuperUser(), 403);

        $data = $request->validate(['enabled' => ['required', 'boolean']]);

        HomepageMaintenance::set((bool) $data['enabled']);

        return redirect()->route('admin.homepage-maintenance.index');
    }
}
