<!doctype html>
@php($settings = app(\App\SettingsRepository::class)->all())
@php($primaryColor = $settings['primary_color'] ?? '#2563eb')
@php($secondaryColor = $settings['secondary_color'] ?? '#09111f')
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Receive demonstration SMS online using public European virtual numbers.">
    <title>@yield('title', ($settings['website_name'] ?? 'GearSMS').' - Free European SMS Numbers')</title>
    <meta name="description" content="{{ $settings['website_description'] ?? 'Receive demonstration SMS online using public European virtual numbers.' }}">
    <style>
        :root{--ink:{{ $secondaryColor }};--muted:#667085;--blue:{{ $primaryColor }};--green:#16a34a;--line:#e6eaf0;--bg:#f6f8fc}
        *{box-sizing:border-box}body{margin:0;font-family:Inter,Segoe UI,Arial,sans-serif;color:var(--ink);background:var(--bg)}
        a{color:inherit;text-decoration:none}button{font:inherit}.container{width:min(1180px,calc(100% - 32px));margin:auto}
        header{height:76px;background:#fff;border-bottom:1px solid var(--line);position:sticky;top:0;z-index:20}
        nav{height:100%;display:flex;align-items:center;justify-content:space-between}.brand{font-size:25px;font-weight:850;letter-spacing:-1px}.brand span{color:var(--blue)}
        .nav-links{display:flex;gap:28px;color:#475467;font-weight:650}.nav-links a:hover{color:var(--blue)}
        .nav-cta{background:var(--ink);color:#fff;padding:11px 18px;border-radius:999px;font-size:14px;font-weight:700}
        .hero{background:linear-gradient(135deg,#eef4ff,#fff 55%,#f1f7ff);padding:82px 0}.hero-grid{display:grid;grid-template-columns:1fr 1fr;gap:70px;align-items:center}
        .eyebrow{text-transform:uppercase;color:var(--blue);font-size:12px;font-weight:800;letter-spacing:.16em}.hero h1{font-size:64px;line-height:.98;margin:18px 0;letter-spacing:-3px}.hero h1 span{color:var(--blue)}
        .hero p{font-size:18px;line-height:1.65;color:var(--muted);max-width:590px}.actions{display:flex;gap:12px;margin-top:28px}.button{display:inline-flex;align-items:center;justify-content:center;padding:13px 20px;border-radius:10px;font-weight:750;border:0}.button.primary{background:var(--blue);color:#fff}.button.secondary{background:#fff;border:1px solid #d0d5dd}
        .phone-card{background:#fff;border:1px solid #dfe4ec;border-radius:24px;padding:24px;box-shadow:0 24px 70px #1d4ed81a}.phone-head{display:flex;justify-content:space-between;align-items:center;margin-bottom:18px}.number{font-size:22px;font-weight:800}.live{color:#15803d;background:#dcfce7;padding:7px 11px;border-radius:999px;font-size:13px;font-weight:750}.message{display:grid;grid-template-columns:42px 1fr auto;gap:13px;align-items:center;padding:16px 0;border-top:1px solid var(--line)}.avatar{width:42px;height:42px;border-radius:12px;background:#edf2ff;display:grid;place-items:center;font-weight:800;color:#1d4ed8}.message strong{display:block;margin-bottom:4px}.message small{color:var(--muted);line-height:1.45}.code{font-size:20px;font-weight:850;color:var(--blue);background:#eef4ff;padding:9px;border-radius:10px}
        section{padding:70px 0}.section-title{text-align:center;margin-bottom:34px}.section-title h2{font-size:38px;margin:0 0 10px;letter-spacing:-1.5px}.section-title p{color:var(--muted)}
        .grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px}.country-card,.number-card{background:#fff;border:1px solid var(--line);border-radius:16px;padding:22px}.country-card{display:flex;gap:15px;align-items:center}.flag{font-size:34px}.country-card h3{margin:0 0 5px}.muted{color:var(--muted)}.count{margin-left:auto;background:#edf4ff;color:#1d4ed8;padding:6px 9px;border-radius:999px;font-size:12px;font-weight:800}
        .number-card h3{margin:12px 0 7px}.number-card .phone{font-size:22px;font-weight:850}.number-card .actions{margin-top:18px}.number-card .button{padding:10px 14px;font-size:13px}
        .faq{max-width:820px;margin:auto}.faq details{background:#fff;border:1px solid var(--line);border-radius:12px;margin-bottom:10px;padding:17px 20px}.faq summary{cursor:pointer;font-weight:750}.faq p{color:var(--muted);line-height:1.6}
        footer{background:#09111f;color:#fff;padding:48px 0}.footer-grid{display:grid;grid-template-columns:2fr 1fr 1fr}.footer-grid p{color:#98a2b3;max-width:420px}.copyright{border-top:1px solid #1f2937;margin-top:30px;padding-top:20px;color:#98a2b3;font-size:13px}
        .page-head{padding:58px 0 38px;background:#eef4ff}.page-head h1{font-size:46px;margin:8px 0}.page-head p{color:var(--muted);font-size:18px}.pagination{margin-top:24px}.pagination nav{height:auto}.pagination svg{width:18px}
        .inbox-card{background:#fff;border:1px solid var(--line);border-radius:18px;overflow:hidden}.inbox-top{padding:24px;border-bottom:1px solid var(--line);display:flex;justify-content:space-between}.inbox-message{display:grid;grid-template-columns:44px 1fr auto;gap:14px;padding:20px;border-bottom:1px solid var(--line)}.inbox-message time{color:var(--muted);font-size:13px}
        @media(max-width:800px){.nav-links{display:none}.hero-grid{grid-template-columns:1fr}.hero h1{font-size:48px}.grid{grid-template-columns:1fr 1fr}.footer-grid{grid-template-columns:1fr}.hero{padding:50px 0}}
        @media(max-width:520px){.grid{grid-template-columns:1fr}.hero h1{font-size:40px}.actions{flex-direction:column}.phone-card{padding:16px}.message{grid-template-columns:36px 1fr}.code{grid-column:2}.inbox-message{grid-template-columns:40px 1fr}.inbox-message time{grid-column:2}}
    </style>
</head>
<body>
<header><nav class="container">
    <a class="brand" href="{{ route('home') }}">⚙ <span>GearSMS</span></a>
    <div class="nav-links"><a href="{{ route('home') }}">Home</a><a href="{{ route('countries') }}">Countries</a><a href="{{ route('home') }}#faq">FAQ</a><a href="{{ route('home') }}#about">About</a></div>
    <a class="nav-cta" href="{{ route('countries') }}">Browse numbers</a>
</nav></header>
@yield('content')
@php($footerAd = \App\Models\AdPlacement::query()->where('location', 'footer_ad')->where('is_enabled', true)->first())
@if($footerAd)
<div class="container" style="padding:20px 0">{!! $footerAd->code !!}</div>
@endif
<footer><div class="container"><div class="footer-grid"><div><a class="brand" href="{{ route('home') }}">⚙ <span>GearSMS</span></a><p>Public demonstration SMS platform for testing and education. No real subscriber messages are used.</p></div><div><strong>Explore</strong><p><a href="{{ route('countries') }}">Countries</a><br><a href="{{ route('home') }}#faq">FAQ</a></p></div><div><strong>Legal</strong><p>Privacy Policy<br>Terms & Conditions<br>Disclaimer</p></div></div><div class="copyright">© {{ date('Y') }} GearSMS. All rights reserved.</div></div></footer>
</body>
</html>
