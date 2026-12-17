@extends('layouts.public')
@section('title', 'Masuk')

@section('bare')
<div class="login">
  <div class="l">
    <div style="display:inline-flex;padding:18px;border-radius:20px;background:rgba(224,182,74,.12);color:var(--gold)"><x-icon name="paw" size="48" /></div>
    <h1 style="margin-top:14px">Selamat datang kembali</h1>
    <p class="mut" style="max-width:340px">Masuk untuk memantau booking, pembayaran, dan layanan hewan kesayangan atau bisnis Anda.</p>
  </div>
  <div class="r">
    <form class="form" method="POST" action="{{ route('login.attempt') }}">
      @csrf
      @include('partials.flash')
      <x-field name="email" label="Email" type="email" placeholder="nama@email.com" required autofocus />
      <x-field name="password" label="Password" type="password" placeholder="Masukkan password" required />
      <div class="row sp"><label class="check"><input type="checkbox" name="remember" value="1"> Ingat saya</label></div>
      <button class="btn block lg" type="submit">Masuk</button>
    </form>
    <div class="card mt" style="padding:14px 16px">
      <div class="b sm" style="margin-bottom:4px"><x-icon name="lock" size="15" class="gold-t" /> Role ditentukan oleh akun, bukan dipilih di formulir</div>
      <p class="sm mut" style="margin:0">Setelah login, Anda otomatis diarahkan ke area sesuai role (Pelanggan, Pemilik Bisnis, atau Admin).</p>
    </div>
    <div class="card mt" style="padding:14px 16px">
      <div class="row sp" style="margin-bottom:10px;align-items:center">
        <span class="b sm"><x-icon name="flask" size="15" class="gold-t" /> Pilih Akun Demo Praktikum</span>
        <span class="sm mut" style="font-size:11px">Klik untuk isi otomatis</span>
      </div>
      <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(145px,1fr));gap:8px">
        <button type="button" class="btn sm line" style="text-align:left;justify-content:flex-start;padding:8px 10px;height:auto;flex-direction:column;align-items:flex-start;gap:2px" data-demo-email="admin@pawcare.test" data-demo-password="password">
          <b style="font-size:12px">Admin Platform</b>
          <span class="mut" style="font-size:11px;font-weight:400">admin@pawcare.test</span>
        </button>
        <button type="button" class="btn sm line" style="text-align:left;justify-content:flex-start;padding:8px 10px;height:auto;flex-direction:column;align-items:flex-start;gap:2px" data-demo-email="owner@pawcare.test" data-demo-password="password">
          <b style="font-size:12px">Business Owner 1</b>
          <span class="mut" style="font-size:11px;font-weight:400">owner@pawcare.test</span>
        </button>
        <button type="button" class="btn sm line" style="text-align:left;justify-content:flex-start;padding:8px 10px;height:auto;flex-direction:column;align-items:flex-start;gap:2px" data-demo-email="owner2@pawcare.test" data-demo-password="password">
          <b style="font-size:12px">Business Owner 2</b>
          <span class="mut" style="font-size:11px;font-weight:400">owner2@pawcare.test</span>
        </button>
        <button type="button" class="btn sm line" style="text-align:left;justify-content:flex-start;padding:8px 10px;height:auto;flex-direction:column;align-items:flex-start;gap:2px" data-demo-email="customer@pawcare.test" data-demo-password="password">
          <b style="font-size:12px">Customer 1</b>
          <span class="mut" style="font-size:11px;font-weight:400">customer@pawcare.test</span>
        </button>
        <button type="button" class="btn sm line" style="text-align:left;justify-content:flex-start;padding:8px 10px;height:auto;flex-direction:column;align-items:flex-start;gap:2px" data-demo-email="budi@pawcare.test" data-demo-password="password">
          <b style="font-size:12px">Customer 2</b>
          <span class="mut" style="font-size:11px;font-weight:400">budi@pawcare.test</span>
        </button>
      </div>
      <p class="sm mut" style="margin:8px 0 0;font-size:11px">Password semua akun demo: <span class="rolecode">password</span></p>
    </div>
    <hr>
    <p class="sm mut" style="margin:0">Belum punya akun? <a href="{{ route('register.customer') }}" class="gold-t">Daftar sebagai pelanggan</a> atau <a href="{{ route('register.owner') }}" class="gold-t">mitra bisnis</a></p>
  </div>
</div>
@endsection