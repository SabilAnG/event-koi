<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrganizationController extends Controller
{
    public function index(Request $request): View
    {
        $orgs = $request->user()->organizations()->orderBy('name')->get();
        return view('organizations.index', compact('orgs'));
    }

    public function switch(Request $request, Organization $organization): RedirectResponse
    {
        abort_unless(
            $request->user()->organizations()->whereKey($organization->id)->exists(),
            403
        );

        $request->session()->put('org_id', $organization->id);
        return back()->with('success', 'Berpindah ke EO: '.$organization->name);
    }
}
