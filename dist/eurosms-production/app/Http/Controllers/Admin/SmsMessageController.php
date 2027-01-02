<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Country;
use App\Models\PhoneNumber;
use App\Models\SmsMessage;
use App\Services\MessageGenerationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SmsMessageController extends Controller
{
    public function index(Request $request): View
    {
        $messages = SmsMessage::query()
            ->with(['phoneNumber.country'])
            ->when($request->search, fn ($query) => $query->where(function ($query) use ($request): void {
                $query->where('sender', 'like', "%{$request->search}%")
                    ->orWhere('body', 'like', "%{$request->search}%")
                    ->orWhere('verification_code', 'like', "%{$request->search}%");
            }))
            ->when($request->country_id, fn ($query) => $query->whereHas('phoneNumber', fn ($query) => $query->where('country_id', $request->country_id)))
            ->when($request->phone_number_id, fn ($query) => $query->where('phone_number_id', $request->phone_number_id))
            ->when($request->sender, fn ($query) => $query->where('sender', 'like', "%{$request->sender}%"))
            ->when($request->status, fn ($query) => $query->where('status', $request->status))
            ->when($request->date, fn ($query) => $query->whereDate('received_at', $request->date))
            ->latest('received_at')
            ->paginate(20)
            ->withQueryString();

        $countries = Country::orderBy('name')->get();
        $numbers = PhoneNumber::with('country')->orderBy('phone_number')->get();

        return view('admin.messages.index', compact('messages', 'countries', 'numbers'));
    }

    public function create(): View
    {
        $numbers = PhoneNumber::with('country')->where('status', 'active')->orderBy('phone_number')->get();

        return view('admin.messages.form', ['message' => new SmsMessage, 'numbers' => $numbers]);
    }

    public function store(Request $request): RedirectResponse
    {
        SmsMessage::create($this->validated($request));

        return redirect()->route('admin.messages.index')->with('success', 'Message created.');
    }

    public function edit(SmsMessage $message): View
    {
        $numbers = PhoneNumber::with('country')->orderBy('phone_number')->get();

        return view('admin.messages.form', compact('message', 'numbers'));
    }

    public function update(Request $request, SmsMessage $message): RedirectResponse
    {
        $message->update($this->validated($request));

        return redirect()->route('admin.messages.index')->with('success', 'Message updated.');
    }

    public function destroy(SmsMessage $message): RedirectResponse
    {
        $message->delete();

        return redirect()->route('admin.messages.index')->with('success', 'Message deleted.');
    }

    public function bulkDestroy(Request $request): RedirectResponse
    {
        $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer', 'exists:sms_messages,id']]);
        SmsMessage::whereIn('id', $request->input('ids'))->delete();

        return redirect()->route('admin.messages.index')->with('success', 'Messages deleted.');
    }

    public function generate(MessageGenerationService $service): RedirectResponse
    {
        $service->generate();

        return redirect()->route('admin.messages.index')->with('success', 'Demonstration message generated.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'phone_number_id' => ['required', 'exists:phone_numbers,id'],
            'sender' => ['required', 'string', 'max:100'],
            'body' => ['required', 'string', 'max:1000'],
            'verification_code' => ['nullable', 'digits:6'],
            'status' => ['required', 'in:delivered,expired,pending'],
            'received_at' => ['required', 'date'],
            'expires_at' => ['nullable', 'date', 'after:received_at'],
        ]);
        $data['expires_at'] ??= now()->addMinutes(10);

        return $data;
    }
}
