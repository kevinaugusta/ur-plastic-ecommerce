@extends('layouts.user')
@section('title', 'Virtual Account Pembayaran')
@section('content')
<div class="page-header" style="background:var(--primary)"><div class="container"><h1 style="text-align:center">{{ $order->payment_method_label }}</h1></div></div>
<div class="container" style="padding:60px 24px;max-width:600px">
    <div class="ur-card" style="text-align:center;padding:40px">
        <h3 style="color:var(--text-muted);font-weight:500;margin-bottom:12px">Simulasi pembayaran dalam waktu</h3>
        <div class="payment-timer" id="timer">10:00</div>
        
        <div style="margin:40px 0;padding:20px;background:var(--bg-light);border-radius:12px">
            <div style="color:var(--text-muted);font-size:14px;margin-bottom:8px">Kode Virtual Account Simulasi</div>
            <div style="font-size:32px;font-weight:800;letter-spacing:2px;color:var(--text-dark);margin-bottom:12px">DEMO-VA</div>
            <button class="btn-outline-ur" onclick="navigator.clipboard.writeText('DEMO-VA');showToast('Disalin ke clipboard')"><i class="fas fa-copy"></i> Salin Nomor</button>
        </div>

        <div style="display:flex;justify-content:space-between;border-bottom:1px solid var(--border);padding-bottom:16px;margin-bottom:16px">
            <span style="color:var(--text-muted)">Total Tagihan</span>
            <strong style="font-size:18px;color:var(--primary)">Rp {{ number_format($order->total,0,',','.') }}</strong>
        </div>

        <div style="text-align:left;margin-bottom:30px">
            <p>Prototipe akademik. Tidak ada rekening pembayaran aktif. Jangan melakukan transfer uang; gunakan tombol simulasi.</p>
        </div>

        <div style="display:flex;gap:16px">
            <form action="/payment/cancel/{{ $order->id }}" method="POST" style="flex:1">@csrf<button type="submit" class="btn-outline-ur" style="width:100%;color:var(--danger);border-color:var(--danger)">Batalkan</button></form>
            <form action="/payment/simulate/{{ $order->id }}" method="POST" style="flex:1">@csrf<button type="submit" class="btn-primary-ur" style="width:100%;justify-content:center">Simulasikan pembayaran</button></form>
        </div>
    </div>
</div>
@push('scripts')
<script>
let t = 600;
const e = document.getElementById('timer');
const i = setInterval(() => {
    t--;
    let m = Math.floor(t/60).toString().padStart(2,'0');
    let s = (t%60).toString().padStart(2,'0');
    e.innerText = m+':'+s;
    if(t<=0) {
        clearInterval(i);
        document.forms[0].submit(); // auto cancel
    }
}, 1000);
</script>
@endpush
@endsection
