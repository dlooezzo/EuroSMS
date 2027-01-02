<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\MessageTemplate;
use App\Models\PhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MessageTemplateController extends Controller
{
    public function index(): View
    {
        $templates = MessageTemplate::with(['country', 'phoneNumber'])->latest()->paginate(20);

        return view('admin.templates.index', compact('templates'));
    }

    public function create(): View
    {
        $countries = Country::orderBy('name')->get();
        $numbers = PhoneNumber::with('country')->orderBy('phone_number')->get();

        return view('admin.templates.form', ['template' => new MessageTemplate, 'countries' => $countries, 'numbers' => $numbers]);
    }

    public function store(Request $request): RedirectResponse
    {
        MessageTemplate::create($this->validated($request));

        return redirect()->route('admin.templates.index')->with('success', 'Template created.');
    }

    public function edit(MessageTemplate $template): View
    {
        $countries = Country::orderBy('name')->get();
        $numbers = PhoneNumber::with('country')->orderBy('phone_number')->get();

        return view('admin.templates.form', compact('template', 'countries', 'numbers'));
    }

    public function update(Request $request, MessageTemplate $template): RedirectResponse
    {
        $template->update($this->validated($request));

        return redirect()->route('admin.templates.index')->with('success', 'Template updated.');
    }

    public function destroy(MessageTemplate $template): RedirectResponse
    {
        $template->delete();

        return redirect()->route('admin.templates.index')->with('success', 'Template deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'country_id' => ['nullable', 'exists:countries,id'],
            'phone_number_id' => ['nullable', 'exists:phone_numbers,id'],
            'name' => ['required', 'string', 'max:100'],
            'sender' => ['required', 'string', 'max:100'],
            'body' => ['required', 'string', 'max:1000'],
            'is_active' => ['sometimes', 'boolean'],
        ]);
        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
