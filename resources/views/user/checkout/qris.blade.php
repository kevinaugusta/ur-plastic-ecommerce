@extends('layouts.user')
@section('title', 'Pembayaran QRIS')
@section('content')
<div class="page-header" style="background:var(--primary)"><div class="container"><h1 style="text-align:center">Pembayaran QRIS</h1></div></div>
<div class="container" style="padding:60px 24px;max-width:500px">
    <div class="ur-card" style="text-align:center;padding:40px">
        <img src="https://upload.wikimedia.org/wikipedia/commons/a/a2/Logo_QRIS.svg" style="height:30px;margin-bottom:20px">
        <h3 style="color:var(--text-muted);font-weight:500;margin-bottom:12px;font-size:15px">Simulasi pembayaran dalam waktu</h3>
        <div class="payment-timer" id="timer" style="font-size:36px;margin:10px 0 30px">10:00</div>
        
        <div style="margin-bottom:30px;padding:20px;border:2px dashed var(--border);border-radius:16px;display:inline-block">
            <div style="width:250px;height:250px;display:grid;place-items:center;background:#f3f5f8;color:#111;font-weight:700;text-align:center">QRIS DEMO<br>Tidak dapat dipindai untuk pembayaran</div>
        </div>

        <div style="font-size:24px;font-weight:800;color:var(--primary);margin-bottom:30px">Rp {{ number_format($order->total,0,',','.') }}</div>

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
        document.forms[0].submit();
    }
}, 1000);
</script>
@endpush
@endsection
