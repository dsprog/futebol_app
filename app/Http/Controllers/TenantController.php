<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TenantController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:120'],
            'slug' => ['nullable','alpha_dash','max:60','unique:tenants,slug'],
            'billing_email' => ['nullable','email'],
        ]);

        $slug = $data['slug'] ?? Str::slug($data['name']);
        $tenant = Tenant::create([
            'name' => $data['name'],
            'slug' => $slug,
            'billing_email' => $data['billing_email'] ?? $request->user()->email,
        ]);

        $request->user()->tenants()->attach($tenant->id, ['role' => 'admin']);

        return redirect()->to("/t/{$tenant->slug}/projects");
    }
}
