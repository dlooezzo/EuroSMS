<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdPlacement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdPlacementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('admin.ads.index', ['placements' => AdPlacement::orderBy('location')->paginate(20)]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.ads.form', ['placement' => new AdPlacement]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        AdPlacement::create($this->validated($request));

        return redirect()->route('admin.ads.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AdPlacement $ad): View
    {
        return view('admin.ads.form', ['placement' => $ad]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AdPlacement $ad): RedirectResponse
    {
        $ad->update($this->validated($request));

        return redirect()->route('admin.ads.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AdPlacement $ad): RedirectResponse
    {
        $ad->delete();

        return redirect()->route('admin.ads.index');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'location' => ['required', 'string', 'max:100'],
            'code' => ['nullable', 'string'],
            'is_enabled' => ['sometimes', 'boolean'],
            'desktop' => ['sometimes', 'boolean'],
            'mobile' => ['sometimes', 'boolean'],
        ]);
        $data['is_enabled'] = $request->boolean('is_enabled');
        $data['desktop'] = $request->boolean('desktop');
        $data['mobile'] = $request->boolean('mobile');

        return $data;
    }
}
