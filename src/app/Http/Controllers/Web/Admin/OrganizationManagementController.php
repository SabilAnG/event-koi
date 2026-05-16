<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrganizationManagementController extends Controller
{
    public function index(): View
    {
        $organizations = Organization::withCount(['events', 'users', 'venues'])->latest()->paginate(20);
        return view('admin.organizations.index', compact('organizations'));
    }

    public function create(): View
    {
        return view('admin.organizations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['slug'] = Str::slug($data['name']);
        $data['is_active'] = (bool) ($data['is_active'] ?? true);
        Organization::create($data);
        return redirect()->route('admin.organizations.index')->with('success', 'Organisasi dibuat.');
    }

    public function edit(Organization $organization): View
    {
        return view('admin.organizations.edit', compact('organization'));
    }

    public function update(Request $request, Organization $organization): RedirectResponse
    {
        $data = $this->validateData($request);
        $data['is_active'] = (bool) ($data['is_active'] ?? false);
        $organization->update($data);
        return redirect()->route('admin.organizations.index')->with('success', 'Organisasi diperbarui.');
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'name'          => 'required|string|max:160',
            'contact_email' => 'nullable|email|max:160',
            'contact_phone' => 'nullable|string|max:30',
            'address'       => 'nullable|string|max:255',
            'city'          => 'nullable|string|max:80',
            'province'      => 'nullable|string|max:80',
            'is_active'     => 'nullable|boolean',
        ]);
    }
}
