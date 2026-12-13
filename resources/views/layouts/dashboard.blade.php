@extends('layouts.base')

@section('body')
@php
    $u = auth()->user();

    // Hitung notifikasi yang belum dibaca khusus Customer.
    $unreadNotifications = $u->isCustomer()
        ? $u->unreadNotifications()->count()
        : 0;

    // Hitung pesan chat belum dibaca untuk Customer atau Owner.
    $unreadChatCount = 0;
    if (\Illuminate\Support\Facades\Schema::hasTable('conversation_messages')) {
        if ($u->isCustomer()) {
            $unreadChatCount = \App\Models\ConversationMessage::query()
                ->whereHas('conversation', fn ($c) => $c->where('customer_id', $u->id))
                ->where('sender_id', '!=', $u->id)
                ->whereNull('read_at')
                ->count();
        } elseif ($u->isOwner()) {
            $unreadChatCount = \App\Models\ConversationMessage::query()
                ->whereHas('conversation.business', fn ($b) => $b->where('owner_id', $u->id))
                ->where('sender_id', '!=', $u->id)
                ->whereNull('read_at')
                ->count();
        }
    }

    $nav = match (true) {
        $u->isAdmin() => [
            ['dashboard', 'Dashboard', 'admin.dashboard', 'admin.dashboard'],
            ['user', 'Pengguna', 'admin.users.index', 'admin.users.*'],
            ['building', 'Manajemen Klien', 'admin.clients.index', 'admin.clients.*'],
            ['scissors', 'Layanan', 'admin.services', 'admin.services'],
            ['calendar', 'Booking', 'admin.bookings', 'admin.bookings'],
            ['credit-card', 'Pembayaran', 'admin.payments', 'admin.payments'],
            ['trending-up', 'Laporan Sistem', 'admin.reports', 'admin.reports'],
            ['settings', 'Profil', 'profile.edit', 'profile.*'],
        ],

        $u->isOwner() => [
            ['dashboard', 'Dashboard', 'owner.dashboard', 'owner.dashboard'],
            ['layout-grid', 'Care Board', 'owner.care-board', 'owner.care-board'],
            ['building', 'Profil Bisnis', 'owner.business.edit', 'owner.business.*'],
            ['calendar-days', 'Kalender & Slot', 'owner.calendar.index', 'owner.calendar.*'],
            ['clock', 'Pengaturan Pre-order', 'owner.jeni.preorder.edit', 'owner.jeni.preorder.*'],
            ['scissors', 'Layanan', 'owner.services.index', 'owner.services.*'],
            ['users', 'Pelanggan', 'owner.customers.index', 'owner.customers.*'],
            ['calendar', 'Booking Masuk', 'owner.bookings.index', 'owner.bookings.*'],
            ['credit-card', 'Pembayaran', 'owner.payments.index', 'owner.payments.*'],
            ['star', 'Ulasan', 'owner.reviews.index', 'owner.reviews.*'],
            ['message', 'Pesan', 'owner.chat.index', 'owner.chat.*'],
            ['receipt', 'Transaksi', 'owner.transactions', 'owner.transactions'],
            ['trending-up', 'Laporan', 'owner.reports', 'owner.reports'],
            ['user', 'Akun', 'profile.edit', 'profile.*'],
        ],

        default => [
            ['home', 'Dashboard', 'customer.dashboard', 'customer.dashboard'],
            ['paw', 'Data Hewan', 'customer.pets.index', 'customer.pets.*'],
            ['search', 'Cari Layanan', 'catalog', 'catalog*'],
            ['calendar', 'Booking Saya', 'customer.bookings.index', 'customer.bookings.*'],
            ['calendar-days', 'Cek Slot & Pre-order', 'customer.jeni.calendar.index', 'customer.jeni.calendar.*'],
            ['message', 'Pesan', 'customer.chat.index', 'customer.chat.*'],
            ['bell', 'Notifikasi', 'customer.notifications.index', 'customer.notifications.*'],
            ['receipt', 'Riwayat Transaksi', 'customer.transactions', 'customer.transactions'],
            ['user', 'Profil', 'profile.edit', 'profile.*'],
        ],
    };

    $roleText = match (true) {
        $u->isAdmin() => 'Area admin platform · role: admin',
        $u->isOwner() => 'Area pemilik bisnis · role: business_owner',
        default => 'Area pelanggan · role: customer',
    };

    $bizName = $u->isOwner()
        ? optional($u->primaryBusiness())->business_name
        : null;
@endphp

<div class="frame">
    <div class="app">
        <aside class="side">
            <div class="lg"><x-icon name="paw" size="20" class="gold-t" /> Paw<b>Care</b></div>

            <div class="role">{{ $roleText }}</div>

            @foreach ($nav as [$icon, $label, $route, $pattern])
                <a
                    href="{{ route($route) }}"
                    class="{{ request()->routeIs($pattern) ? 'on' : '' }}"
                    @if (request()->routeIs($pattern))
                        aria-current="page"
                    @endif
                >
                    <x-icon :name="$icon" size="18" />

                    <span>{{ $label }}</span>

                    @if (
                        $route === 'customer.notifications.index'
                        && $unreadNotifications > 0
                    )
                        <span
                            aria-label="{{ $unreadNotifications }} notifikasi belum dibaca"
                            style="
                                margin-left:auto;
                                min-width:20px;
                                padding:2px 6px;
                                border-radius:12px;
                                background:#e5b63f;
                                color:#102044;
                                font-size:12px;
                                font-weight:700;
                                text-align:center;
                            "
                        >
                            {{ $unreadNotifications > 99 ? '99+' : $unreadNotifications }}
                        </span>
                    @endif

                    @if (
                        in_array($route, ['customer.chat.index', 'owner.chat.index'], true)
                        && $unreadChatCount > 0
                    )
                        <span
                            aria-label="{{ $unreadChatCount }} pesan belum dibaca"
                            style="
                                margin-left:auto;
                                min-width:20px;
                                padding:2px 6px;
                                border-radius:12px;
                                background:#3ecf8e;
                                color:#062616;
                                font-size:12px;
                                font-weight:700;
                                text-align:center;
                            "
                        >
                            {{ $unreadChatCount > 99 ? '99+' : $unreadChatCount }}
                        </span>
                    @endif
                </a>
            @endforeach

            <div class="me">
                <span class="av {{ $u->isCustomer() ? 'bl' : '' }}">
                    {{ initials($u->name) }}
                </span>

                <div>
                    <span class="b sm">{{ $u->name }}</span>
                    <small>{{ $bizName ?? $u->roleLabel() }}</small>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn sm danger out">
                    <x-icon name="log-out" size="16" /> Keluar
                </button>
            </form>
        </aside>

        <section class="main">
            <div class="top">
                <div>
                    @if ($bizName)
                        <div class="biz-eyebrow"><x-icon name="building" size="14" /> {{ $bizName }}</div>
                    @endif

                    <h2>@yield('heading')</h2>
                    <p>@yield('subtitle')</p>
                </div>

                <div class="row">
                    @yield('actions')
                </div>
            </div>

            @include('partials.flash')

            @yield('content')
        </section>
    </div>
</div>
@endsection
