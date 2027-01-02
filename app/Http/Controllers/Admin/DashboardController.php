<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Country;
use App\Models\Page;
use App\Models\PhoneNumber;
use App\Models\SmsMessage;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $stats = [
            'countries' => Country::count(),
            'numbers' => PhoneNumber::count(),
            'active_numbers' => PhoneNumber::where('status', 'active')->count(),
            'inactive_numbers' => PhoneNumber::whereIn('status', ['inactive', 'maintenance', 'hidden'])->count(),
            'messages' => SmsMessage::count(),
            'articles' => Article::count(),
            'pages' => Page::count(),
        ];
        $recentMessages = SmsMessage::with('phoneNumber.country')->latest('received_at')->limit(8)->get();

        return view('admin.dashboard', compact('stats', 'recentMessages'));
    }
}
