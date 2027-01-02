<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactInquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ContactController extends Controller
{
    public function index(Request $request): View
    {
        $inquiries = ContactInquiry::query()
            ->when($request->search, fn ($query) => $query->where(function ($query) use ($request): void {
                $query->where('name', 'like', "%{$request->search}%")
                    ->orWhere('email', 'like', "%{$request->search}%")
                    ->orWhere('subject', 'like', "%{$request->search}%");
            }))
            ->when($request->filled('status'), fn ($query) => $query->where('is_read', $request->status === 'read'))
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.contacts.index', compact('inquiries'));
    }

    public function show(ContactInquiry $inquiry): View
    {
        $inquiry->update(['is_read' => true]);

        return view('admin.contacts.show', compact('inquiry'));
    }

    public function update(Request $request, ContactInquiry $inquiry): RedirectResponse
    {
        $request->validate(['is_read' => ['required', 'boolean']]);
        $inquiry->update(['is_read' => $request->boolean('is_read')]);

        return redirect()->back();
    }

    public function destroy(ContactInquiry $inquiry): RedirectResponse
    {
        $inquiry->delete();

        return redirect()->route('admin.contacts.index');
    }
}
