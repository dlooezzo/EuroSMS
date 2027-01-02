<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Admin') - GearSMS</title>
    @vite(['resources/js/editor.js'])
    <style>
        *{box-sizing:border-box}body{margin:0;font-family:Inter,Segoe UI,Arial,sans-serif;background:#f5f7fb;color:#101828}a{color:inherit;text-decoration:none}
        .shell{display:grid;grid-template-columns:240px 1fr;min-height:100vh}.sidebar{background:#09111f;color:#fff;padding:28px 20px}.brand{font-size:22px;font-weight:850;margin-bottom:34px}.brand span{color:#60a5fa}.side-link{display:block;padding:12px 14px;border-radius:8px;color:#98a2b3;margin-bottom:6px}.side-link:hover,.side-link.active{background:#1d2939;color:#fff}.main{min-width:0}.topbar{height:72px;background:#fff;border-bottom:1px solid #e4e7ec;padding:0 28px;display:flex;align-items:center;justify-content:space-between}.content{padding:28px}.cards{display:grid;grid-template-columns:repeat(4,1fr);gap:16px}.card{background:#fff;border:1px solid #e4e7ec;border-radius:12px;padding:20px}.stat{font-size:30px;font-weight:850;margin-top:8px}.label{color:#667085;font-size:13px}.panel{background:#fff;border:1px solid #e4e7ec;border-radius:12px;margin-top:22px;overflow:hidden}.panel h2{font-size:18px;margin:0;padding:18px 20px;border-bottom:1px solid #e4e7ec}.table{width:100%;border-collapse:collapse}.table th,.table td{text-align:left;padding:13px 20px;border-bottom:1px solid #eaecf0;font-size:14px}.table th{color:#667085;background:#fafbfc}.empty{padding:24px;color:#667085}.btn{border:0;border-radius:8px;padding:10px 14px;font-weight:700;background:#2563eb;color:#fff;cursor:pointer}.logout{background:none;border:0;color:#667085;cursor:pointer}
        @media(max-width:900px){.shell{grid-template-columns:1fr}.sidebar{display:none}.cards{grid-template-columns:repeat(2,1fr)}}
    </style>
</head>
<body><div class="shell">
<aside class="sidebar"><div class="brand">⚙ <span>GearSMS</span></div><a class="side-link active" href="{{ route('admin.dashboard') }}">Dashboard</a><a class="side-link" href="{{ route('admin.countries.index') }}">Countries</a><a class="side-link" href="{{ route('admin.numbers.index') }}">Phone numbers</a><a class="side-link" href="{{ route('admin.templates.index') }}">Message templates</a><a class="side-link" href="{{ route('admin.messages.index') }}">Messages</a><a class="side-link" href="{{ route('admin.pages.index') }}">CMS pages</a><a class="side-link" href="{{ route('admin.categories.index') }}">Categories</a><a class="side-link" href="{{ route('admin.articles.index') }}">Articles</a><a class="side-link" href="{{ route('admin.faqs.index') }}">FAQs</a><a class="side-link" href="{{ route('admin.settings.edit') }}">Settings</a><a class="side-link" href="{{ route('admin.ads.index') }}">Advertising</a><a class="side-link" href="{{ route('admin.analytics') }}">Analytics</a><a class="side-link" href="{{ route('admin.contacts.index') }}">Contacts</a><a class="side-link" href="{{ route('admin.backups.index') }}">Backups</a><a class="side-link" href="{{ route('admin.activity') }}">Activity</a><a class="side-link" href="{{ route('home') }}">View website</a></aside>
<main class="main"><div class="topbar"><strong>Administration</strong><form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="logout">Logout</button></form></div><div class="content">@yield('content')</div></main>
</div>
<script type="module">document.querySelectorAll('textarea[name="content"]').forEach(function(el){new window.EasyMDE({element:el,spellChecker:false,minHeight:'220px'});});</script>
</body>
</html>
