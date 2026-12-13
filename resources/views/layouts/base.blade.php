<!doctype html>
<html lang="id" data-theme="dark">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="csrf-token" content="{{ csrf_token() }}">
<meta name="reverb-key" content="{{ config('broadcasting.connections.reverb.key') }}">
<meta name="reverb-host" content="{{ config('broadcasting.connections.reverb.options.host') }}">
<meta name="reverb-port" content="{{ config('broadcasting.connections.reverb.options.port') }}">
<meta name="reverb-scheme" content="{{ config('broadcasting.connections.reverb.options.scheme') }}">
<meta name="realtime-user-id" content="{{ auth()->id() }}">
<meta name="realtime-conversation-id" content="{{ request()->route('conversation') ?? '' }}">
<meta name="realtime-business-id" content="{{ auth()->check() && auth()->user()->isOwner() ? auth()->user()->primaryBusiness()?->id : '' }}">
<title>@yield('title', 'PawCare') · PawCare</title>
<link rel="icon" href="data:image/svg+xml,<svg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 24 24%22 fill=%22none%22 stroke=%22%23e0b64a%22 stroke-width=%222%22 stroke-linecap=%22round%22 stroke-linejoin=%22round%22><circle cx=%2211%22 cy=%224%22 r=%222%22/><circle cx=%2218%22 cy=%228%22 r=%222%22/><circle cx=%2220%22 cy=%2216%22 r=%222%22/><path d=%22M9 10a5 5 0 0 1 5 5v3.5a3.5 3.5 0 0 1-6.84 1.045Q6.52 17.48 4.46 16.84A3.5 3.5 0 0 1 5.5 10Z%22/></svg>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/pawcare.css') }}">
@livewireStyles
@stack('head')
</head>
<body>
<div class="wrap">
  @yield('body')
</div>
<script src="{{ asset('vendor/pusher.min.js') }}" defer></script>
<script src="{{ asset('vendor/laravel-echo.js') }}" defer></script>
<script src="{{ asset('js/realtime.js') }}" defer></script>
<script src="{{ asset('js/app.js') }}" defer></script>
@livewireScripts
@stack('scripts')
</body>
</html>
