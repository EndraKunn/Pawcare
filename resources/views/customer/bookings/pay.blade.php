@extends('layouts.dashboard')
@section('title', 'Pembayaran')
@section('heading', 'Pembayaran')
@section('subtitle', 'Invoice '.$booking->invoice_number)
@section('actions')<a class="btn line" href="{{ route('customer.bookings.show', $booking->id) }}">← Detail booking</a>@endsection

@section('content')
@php
  $pay = $booking->payment;
  $biz = $booking->business;
  $channels = $gatewayChannels ?? \App\Services\PaymentGatewayService::CHANNELS;
  $attempt = $latestAttempt ?? null;
  $resp = is_array($attempt?->response_payload) ? $attempt->response_payload : [];
  $qrUrl = $attempt?->qr_code_url ?: ($pay->gateway_payment_type === 'qris' ? $pay->gateway_payment_url : null);
  $vaNumbers = is_array($resp['va_numbers'] ?? null) ? $resp['va_numbers'] : [];
  $permataVa = $resp['permata_va_number'] ?? null;
  $billerCode = $resp['biller_code'] ?? null;
  $billKey = $resp['bill_key'] ?? null;
  $midtransConfigured = filled(config('services.midtrans.server_key'));
@endphp
<div class="grid g2">
  <div>
    <div class="card">
      <h3>Rincian tagihan</h3>
      <p class="sub">{{ $biz->business_name }} · {{ $booking->pet->name }}</p>
      @foreach ($booking->items as $i)
        <div class="sum-row"><span>{{ $i->service->name }} × {{ $i->quantity }} {{ $i->service->unit }}</span><b>{{ rupiah($i->subtotal) }}</b></div>
      @endforeach
      <div class="total"><span>Total pembayaran</span><b>{{ rupiah($pay->amount) }}</b></div>
      <div class="mt row wrapf" style="gap:8px">
        <x-pay :status="$pay->status" />
        @if ($pay->gateway_status)
          <span class="pill gray">{{ $pay->gateway_status_label }}</span>
        @endif
      </div>

      <hr>
      <h3>Rekening transfer manual</h3>
      @if ($biz->bank_account_number)
        <div class="bank mt"><div class="lgo">{{ strtoupper(substr($biz->bank_name ?? 'BANK', 0, 4)) }}</div><div><div class="no">{{ $biz->bank_account_number }}</div><small class="mut">a.n. {{ $biz->bank_account_name ?? $biz->business_name }}</small></div></div>
      @else
        <p class="sm mut">Bisnis belum mengisi rekening. Anda dapat menggunakan metode Midtrans atau menghubungi bisnis.</p>
      @endif
    </div>

    {{-- METODE 1: PAYMENT GATEWAY (MIDTRANS SANDBOX) --}}
    @if ($booking->status !== 'Dibatalkan' && $pay->status !== 'Dibayar')
      <div class="card gold mt">
        <h3><x-icon name="zap" size="18" class="gold-t" /> Bayar Instan via Midtrans (Sandbox)</h3>
        <p class="sub">Pembayaran diproses melalui Midtrans dan diverifikasi otomatis via webhook SHA-512.</p>

        @if (! $midtransConfigured)
          <p class="flash err" style="margin-bottom:12px">
            <x-icon name="alert" size="16" />
            <span><code>MIDTRANS_SERVER_KEY</code> belum diisi di <code>.env</code>. Isi kunci Midtrans Sandbox terlebih dahulu agar transaksi dapat dibuat.</span>
          </p>
        @endif

        @if ($pay->gateway_reference)
          <div style="padding:12px 14px;border:1px solid var(--line);border-radius:12px;background:var(--field);margin-bottom:14px">
            <div class="row sp wrapf">
              <strong class="gold-t">{{ $pay->gateway_reference }}</strong>
              <span class="pill wait">{{ $pay->gateway_status_label ?? 'Menunggu' }}</span>
            </div>
            <small class="mut" style="display:block;margin-top:4px">
              Metode: <b>{{ $channels[$pay->gateway_payment_type] ?? strtoupper((string) $pay->gateway_payment_type) }}</b>
              @if ($pay->gateway_transaction_id) · ID Midtrans: {{ $pay->gateway_transaction_id }} @endif
            </small>
            @if ($pay->gateway_expires_at)
              <small class="mut" style="display:block">Berlaku hingga: {{ $pay->gateway_expires_at->translatedFormat('d M Y, H:i') }}</small>
            @endif

            @if ($qrUrl)
              <div style="margin-top:12px;text-align:center;padding:12px;background:#fff;border-radius:10px">
                <img src="{{ $qrUrl }}" alt="QRIS Midtrans" style="max-width:210px;width:100%;height:auto;display:inline-block">
                <div style="margin-top:6px"><a class="btn sm line" href="{{ $qrUrl }}" target="_blank" rel="noopener">Buka gambar QRIS</a></div>
              </div>
            @elseif (! empty($vaNumbers))
              @foreach ($vaNumbers as $va)
                <div style="margin-top:10px;padding:10px 12px;border-radius:10px;background:rgba(224,182,74,.10);border:1px solid rgba(224,182,74,.3)">
                  <small class="mut">Virtual Account {{ strtoupper($va['bank'] ?? '') }}</small>
                  <div class="b" style="font-size:18px;letter-spacing:1px">{{ $va['va_number'] ?? '-' }}</div>
                </div>
              @endforeach
            @elseif ($permataVa)
              <div style="margin-top:10px;padding:10px 12px;border-radius:10px;background:rgba(224,182,74,.10);border:1px solid rgba(224,182,74,.3)">
                <small class="mut">Permata Virtual Account</small>
                <div class="b" style="font-size:18px;letter-spacing:1px">{{ $permataVa }}</div>
              </div>
            @elseif ($billKey)
              <div style="margin-top:10px;padding:10px 12px;border-radius:10px;background:rgba(224,182,74,.10);border:1px solid rgba(224,182,74,.3)">
                <small class="mut">Mandiri Bill Payment</small>
                <div class="sm">Kode Perusahaan: <b>{{ $billerCode }}</b></div>
                <div class="b" style="font-size:18px;letter-spacing:1px">{{ $billKey }}</div>
              </div>
            @elseif ($pay->gateway_payment_url)
              <div style="margin-top:10px">
                <a class="btn sm" href="{{ $pay->gateway_payment_url }}" target="_blank" rel="noopener">Lanjutkan Pembayaran di Midtrans</a>
              </div>
            @endif
          </div>
        @endif

        <form method="POST" action="{{ route('customer.bookings.pay.gateway', $booking->id) }}" class="form">
          @csrf
          <x-field name="channel" label="Pilih metode pembayaran Midtrans" type="select" :options="$channels" :value="$pay->gateway_payment_type ?? 'qris'" required />
          <button class="btn block" type="submit">
            {{ $pay->gateway_reference ? 'Perbarui Sesi Midtrans' : 'Buat Pembayaran Midtrans' }}
          </button>
        </form>
        <p class="note">Nominal diambil langsung dari tagihan server ({{ rupiah($pay->amount) }}). Status menjadi Dibayar setelah webhook terverifikasi diterima server.</p>
      </div>
    @endif
  </div>

  <div class="card">
    <h3>Unggah bukti pembayaran (Transfer Manual)</h3>
    <p class="sub">Format JPG, PNG, WebP, atau PDF. Maksimal 2 MB.</p>
    @if ($booking->status === 'Dibatalkan')
      <p class="flash err">Booking dibatalkan, tidak dapat dibayar.</p>
    @elseif ($pay->status === 'Dibayar')
      <p class="flash ok"><x-icon name="check-circle" size="16" /> Pembayaran sudah diverifikasi pada {{ $pay->paid_at?->translatedFormat('d M Y, H.i') }}.</p>
    @elseif ($pay->status === 'Menunggu Verifikasi')
      <p class="flash ok"><x-icon name="clock" size="16" /> Bukti pembayaran sudah dikirim dan menunggu verifikasi bisnis.</p>
      <a class="btn sm line" href="{{ route('payments.proof', $pay->id) }}" target="_blank" rel="noopener">Lihat bukti yang dikirim</a>
    @else
      @if ($pay->status === 'Ditolak')<p class="flash err">Bukti / pembayaran ditolak: {{ $pay->reject_reason }}. Silakan unggah ulang atau gunakan Midtrans.</p>@endif
      <form method="POST" action="{{ route('customer.bookings.pay.store', $booking->id) }}" enctype="multipart/form-data">
        @csrf
        <div class="drop"><div class="big"><x-icon name="receipt" size="32" /></div><p class="b" style="margin:4px 0">Pilih file bukti transfer</p>
          <input type="file" name="proof" accept=".jpg,.jpeg,.png,.webp,.pdf" required>
        </div>
        @error('proof')<p class="err-t">{{ $message }}</p>@enderror
        <button class="btn block mt" type="submit">Kirim bukti pembayaran</button>
      </form>
      <p class="note">Setelah dikirim, status berubah menjadi Menunggu Verifikasi sampai bisnis memeriksanya.</p>
    @endif
  </div>
</div>
@endsection
