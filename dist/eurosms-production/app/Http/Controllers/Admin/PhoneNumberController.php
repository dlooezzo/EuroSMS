<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\PhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PhoneNumberController extends Controller
{
    public function index(Request $request): View
    {
        $numbers = PhoneNumber::query()->with('country')
            ->when($request->search, fn ($query) => $query->where('phone_number', 'like', "%{$request->search}%"))
            ->when($request->country_id, fn ($query) => $query->where('country_id', $request->country_id))
            ->orderBy('display_order')->paginate(20)->withQueryString();
        $countries = Country::orderBy('name')->get();

        return view('admin.numbers.index', compact('numbers', 'countries'));
    }

    public function create(): View
    {
        $countries = Country::orderBy('name')->get();

        return view('admin.numbers.form', ['number' => new PhoneNumber, 'countries' => $countries]);
    }

    public function store(Request $request): RedirectResponse
    {
        PhoneNumber::create($this->validated($request));

        return redirect()->route('admin.numbers.index')->with('success', 'Number created.');
    }

    public function edit(PhoneNumber $number): View
    {
        $countries = Country::orderBy('name')->get();

        return view('admin.numbers.form', compact('number', 'countries'));
    }

    public function update(Request $request, PhoneNumber $number): RedirectResponse
    {
        $number->update($this->validated($request));

        return redirect()->route('admin.numbers.index')->with('success', 'Number updated.');
    }

    public function destroy(PhoneNumber $number): RedirectResponse
    {
        $number->delete();

        return redirect()->route('admin.numbers.index')->with('success', 'Number deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'country_id' => ['required', 'exists:countries,id'],
            'phone_number' => ['required', 'string', 'max:30'],
            'status' => ['required', 'in:active,inactive,maintenance,hidden'],
            'is_featured' => ['sometimes', 'boolean'],
            'display_order' => ['required', 'integer', 'min:0'],
        ]);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['slug'] = Str::slug($data['phone_number'].' '.uniqid());

        return $data;
    }
}
