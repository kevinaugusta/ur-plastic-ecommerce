@extends('layouts.user')
@section('title', 'Keranjang')
@section('content')
<div class="container" style="padding:40px 24px;min-height:70vh">
    <h1 style="font-size:28px;font-weight:700;margin-bottom:30px">Keranjang</h1>
    @if($cartItems->isEmpty())
    <div style="text-align:center;padding:60px 0">
        <i class="fas fa-shopping-cart" style="font-size:80px;color:var(--border);margin-bottom:20px"></i>
        <h3>Keranjang belanja kosong</h3>
        <p style="color:var(--text-muted);margin-bottom:24px">Silahkan cari produk kebutuhan Anda</p>
        <a href="/products" class="btn-primary-ur">Mulai Belanja</a>
    </div>
    @else
    <div style="display:flex;gap:40px;align-items:flex-start">
        <div style="flex:1;min-width:0">
            @foreach($cartItems as $item)
            <div class="ur-card" style="display:flex;gap:20px;align-items:center;margin-bottom:16px" id="cart-item-{{ $item->id }}">
                <img src="{{ $item->product->primaryImage ? asset($item->product->primaryImage->image_path) : 'https://placehold.co/100x100' }}" style="width:80px;height:80px;object-fit:cover;border-radius:8px">
                <div style="flex:1">
                    <div style="font-weight:600;font-size:15px;margin-bottom:4px">{{ $item->product->name }}</div>
                    @if($item->variant) <div style="font-size:12px;color:var(--text-muted);margin-bottom:6px">Varian: {{ $item->variant->color_name }}</div> @endif
                    <div style="color:var(--primary);font-weight:700;font-size:15px" id="price-{{ $item->id }}">Rp {{ number_format(($item->product->final_price + ($item->variant ? $item->variant->additional_price : 0)),0,',','.') }}</div>
                </div>
                <div style="display:flex;align-items:center;background:var(--bg-light);border-radius:8px;padding:4px">
                    <button type="button" onclick="updateCartQty({{ $item->id }}, -1)" style="border:none;background:none;width:30px;height:30px;cursor:pointer"><i class="fas fa-minus"></i></button>
                    <input type="number" id="qty-{{ $item->id }}" value="{{ $item->quantity }}" style="width:40px;text-align:center;border:none;background:none;font-weight:600" readonly>
                    <button type="button" onclick="updateCartQty({{ $item->id }}, 1)" style="border:none;background:none;width:30px;height:30px;cursor:pointer"><i class="fas fa-plus"></i></button>
                </div>
                <div style="width:120px;text-align:right;font-weight:700" id="subtotal-{{ $item->id }}">Rp {{ number_format($item->subtotal,0,',','.') }}</div>
                <button type="button" onclick="deleteCart({{ $item->id }})" style="color:var(--danger);background:none;border:none;font-size:18px;cursor:pointer;padding:10px"><i class="fas fa-trash-alt"></i></button>
            </div>
            @endforeach
        </div>
        <aside style="width:320px">
            <div class="sidebar-filter" style="position:sticky;top:90px">
                <h3 style="border-bottom:1px solid var(--border);padding-bottom:16px;margin-bottom:16px">Orderan</h3>
                <div style="display:flex;justify-content:space-between;margin-bottom:12px;font-size:14px;color:var(--text-muted)">
                    <span>Subtotal (<span id="totalItems">{{ $cartItems->count() }}</span> Items)</span>
                    <strong id="summarySubtotal" style="color:var(--text-dark)">Rp {{ number_format($subtotal,0,',','.') }}</strong>
                </div>
                <div style="display:flex;justify-content:space-between;margin-bottom:24px;font-size:16px;font-weight:700">
                    <span>Estimasi Harga</span>
                    <span id="summaryTotal" style="color:var(--primary)">Rp {{ number_format($subtotal,0,',','.') }}</span>
                </div>
                <a href="/checkout/shipping" class="btn-primary-ur" style="width:100%;justify-content:center">Proses Checkout <i class="fas fa-arrow-right"></i></a>
            </div>
        </aside>
    </div>
    @endif
</div>
@push('scripts')
<script>
function updateCartQty(id, change) {
    const input = document.getElementById('qty-'+id);
    const newQty = parseInt(input.value) + change;
    if(newQty < 1) return;
    
    fetch('/cart/'+id, {
        method: 'PATCH',
        headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF},
        body: JSON.stringify({quantity: newQty})
    }).then(r=>r.json()).then(d=>{
        if(d.success){
            input.value = newQty;
            document.getElementById('subtotal-'+id).innerText = formatRupiah(d.item_subtotal);
            document.getElementById('summarySubtotal').innerText = formatRupiah(d.total);
            document.getElementById('summaryTotal').innerText = formatRupiah(d.total);
        }
    });
}
function deleteCart(id) {
    if(!confirm('Hapus produk dari keranjang?')) return;
    fetch('/cart/'+id, {
        method: 'DELETE',
        headers: {'X-CSRF-TOKEN': CSRF}
    }).then(r=>r.json()).then(d=>{
        if(d.success){
            document.getElementById('cart-item-'+id).remove();
            document.getElementById('summarySubtotal').innerText = formatRupiah(d.total);
            document.getElementById('summaryTotal').innerText = formatRupiah(d.total);
            document.getElementById('totalItems').innerText = d.cart_count;
            document.getElementById('cartBadge').innerText = d.cart_count;
            if(d.cart_count === 0) location.reload();
        }
    });
}
</script>
@endpush
@endsection
