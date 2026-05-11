@extends('layouts.app')
@section('title', 'Kasir POS')
@section('page-title', 'Kasir POS')
@section('page-subtitle', 'Proses transaksi penjualan')

@push('head')
<style>
    body { overflow: hidden; }
    main { padding: 0 !important; height: calc(100vh - 57px); display: flex; }
</style>
@endpush

@section('content')
<div style="display:flex; width:100%; height:100%; overflow:hidden;">

    {{-- LEFT: Products Panel --}}
    <div style="flex:1; display:flex; flex-direction:column; overflow:hidden; border-right:1px solid rgba(217,119,6,0.12);">

        {{-- Search & Filter --}}
        <div style="padding:1rem 1.25rem; border-bottom:1px solid rgba(217,119,6,0.1); background:#120e0b; display:flex; gap:0.75rem; align-items:center;">
            <div style="flex:1; position:relative;">
                <span style="position:absolute; left:0.85rem; top:50%; transform:translateY(-50%); color:#6b5e52;">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </span>
                <input id="searchInput" type="text" placeholder="Cari menu..." class="form-input" style="padding-left:2.2rem; padding-top:0.5rem; padding-bottom:0.5rem; font-size:0.875rem;">
            </div>
        </div>

        {{-- Category Tabs --}}
        <div style="padding:0.75rem 1.25rem; border-bottom:1px solid rgba(217,119,6,0.1); display:flex; gap:0.5rem; overflow-x:auto; flex-shrink:0;">
            <button onclick="filterCategory(null)" class="cat-btn active" data-cat="" style="white-space:nowrap; padding:0.4rem 1rem; border-radius:9999px; font-size:0.8rem; font-weight:600; border:1px solid #d97706; background:rgba(217,119,6,0.15); color:#fbbf24; cursor:pointer; transition:all 0.2s;">
                Semua
            </button>
            @foreach($categories as $cat)
            <button onclick="filterCategory({{ $cat->id }})" class="cat-btn" data-cat="{{ $cat->id }}" style="white-space:nowrap; padding:0.4rem 1rem; border-radius:9999px; font-size:0.8rem; font-weight:600; border:1px solid rgba(217,119,6,0.2); background:transparent; color:#9d8e80; cursor:pointer; transition:all 0.2s;">
                {{ $cat->name }} <span style="opacity:0.6;">({{ $cat->products_count }})</span>
            </button>
            @endforeach
        </div>

        {{-- Products Grid --}}
        <div id="productsGrid" style="flex:1; overflow-y:auto; padding:1.25rem; display:grid; grid-template-columns:repeat(auto-fill, minmax(155px, 1fr)); gap:1rem; align-content:start;">
            @foreach($products as $product)
            <div class="product-card" id="pcard-{{ $product->id }}" onclick="addToCart({{ $product->id }}, '{{ addslashes($product->name) }}', {{ $product->price }}, {{ $product->stock }})" data-name="{{ strtolower($product->name) }}" data-cat="{{ $product->category_id }}">
                <div style="aspect-ratio:4/3; background:#251e18; position:relative; overflow:hidden;">
                    @if($product->image)
                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" style="width:100%; height:100%; object-fit:cover;">
                    @else
                    <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg,#251e18,#1c1612);">
                        <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#4a3a2a" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M18 8h1a4 4 0 0 1 0 8h-1"/><path d="M2 8h16v9a4 4 0 0 1-4 4H6a4 4 0 0 1-4-4V8z"/>
                        </svg>
                    </div>
                    @endif
                    <div style="position:absolute; top:0.4rem; right:0.4rem;">
                        <span style="background:rgba(0,0,0,0.6); color:#9d8e80; font-size:0.65rem; padding:0.15rem 0.4rem; border-radius:9999px;">stok: {{ $product->stock }}</span>
                    </div>
                </div>
                <div style="padding:0.75rem;">
                    <p style="font-size:0.85rem; font-weight:600; color:#f5f0eb; margin-bottom:0.2rem; line-height:1.3;">{{ $product->name }}</p>
                    <p style="font-size:0.75rem; color:#6b5e52; margin-bottom:0.5rem;">{{ $product->category->name ?? '-' }}</p>
                    <p style="font-size:0.9rem; font-weight:700; color:#d97706;">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- RIGHT: Cart Panel --}}
    <div style="width:320px; flex-shrink:0; display:flex; flex-direction:column; background:#0d0a07;">

        <div style="padding:1rem 1.25rem; border-bottom:1px solid rgba(217,119,6,0.12);">
            <h3 style="font-weight:700; color:#f5f0eb; display:flex; align-items:center; gap:0.5rem;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
                Pesanan
                <span id="cartCount" class="badge badge-amber" style="margin-left:auto; display:none;">0</span>
            </h3>
        </div>

        {{-- Cart Items Wrapper --}}
        <div style="flex:1; overflow-y:auto; padding:0.75rem 1rem; display:flex; flex-direction:column;">
            {{-- Tampilan saat keranjang kosong --}}
            <div id="emptyCart" style="display:flex; flex-direction:column; align-items:center; justify-content:center; height:100%; color:#4a3a2a; text-align:center; gap:0.75rem;">
                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" opacity="0.4">
                    <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                </svg>
                <p style="font-size:0.85rem;">Belum ada pesanan.<br>Klik produk untuk menambah.</p>
            </div>

            {{-- Container untuk list item yang ditambahkan --}}
            <div id="cartItems" style="display:none;"></div>
        </div>

        {{-- Order Summary --}}
        <div style="padding:1rem 1.25rem; border-top:1px solid rgba(217,119,6,0.12); display:flex; flex-direction:column; gap:0.6rem;">
            <div style="display:flex; justify-content:space-between; color:#9d8e80; font-size:0.85rem;">
                <span>Subtotal</span>
                <span id="subtotalText">Rp 0</span>
            </div>
            <div style="display:flex; justify-content:space-between; font-size:1.1rem; font-weight:800; color:#f5f0eb; padding-top:0.4rem; border-top:1px solid rgba(217,119,6,0.1);">
                <span>Total</span>
                <span id="totalText" style="color:#d97706;">Rp 0</span>
            </div>

            {{-- Payment Method --}}
            <div style="margin-top:0.4rem;">
                <label class="form-label">Metode Pembayaran</label>
                <select id="paymentMethod" class="form-input" style="font-size:0.85rem; padding:0.5rem 0.85rem;">
                    <option value="cash">💵 Tunai</option>
                    <option value="qris">📱 QRIS</option>
                    <option value="transfer">🏦 Transfer</option>
                </select>
            </div>

            <div id="cashFields">
                <label class="form-label">Uang Diterima</label>
                <input id="amountTendered" type="number" min="0" placeholder="0" class="form-input" style="font-size:0.85rem; padding:0.5rem 0.85rem;" oninput="calcChange()">
                <div style="display:flex; justify-content:space-between; margin-top:0.5rem; font-size:0.85rem;">
                    <span style="color:#9d8e80;">Kembalian</span>
                    <span id="changeText" style="font-weight:700; color:#4ade80;">Rp 0</span>
                </div>
            </div>

            <button id="checkoutBtn" onclick="checkout()" class="btn-primary" style="width:100%; margin-top:0.4rem; padding:0.9rem; font-size:1rem; opacity:0.4; pointer-events:none;">
                Proses Pembayaran
            </button>
            <button onclick="clearCart()" style="width:100%; background:none; border:1px solid rgba(217,119,6,0.15); color:#6b5e52; border-radius:0.625rem; padding:0.5rem; font-size:0.8rem; cursor:pointer; transition:all 0.2s; font-family:inherit;" onmouseover="this.style.borderColor='rgba(239,68,68,0.3)'; this.style.color='#f87171'" onmouseout="this.style.borderColor='rgba(217,119,6,0.15)'; this.style.color='#6b5e52'">
                Bersihkan Pesanan
            </button>
        </div>
    </div>
</div>

{{-- Checkout Success Modal --}}
<div id="successModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.75); z-index:100; align-items:center; justify-content:center; backdrop-filter:blur(4px);">
    <div style="background:#1c1612; border:1px solid rgba(217,119,6,0.3); border-radius:1.25rem; padding:2.5rem; max-width:380px; width:90%; text-align:center;" class="animate-fadeInUp">
        <div style="width:70px;height:70px; background:rgba(34,197,94,0.15); border-radius:50%; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem;">
            <svg width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="#4ade80" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg>
        </div>
        <h3 style="font-size:1.4rem; font-weight:700; color:#f5f0eb; margin-bottom:0.5rem;">Transaksi Berhasil!</h3>
        <p id="modalChange" style="color:#4ade80; font-size:1.1rem; font-weight:700; margin-bottom:0.3rem;"></p>
        <p id="modalTrxId" style="color:#6b5e52; font-size:0.85rem; margin-bottom:1.5rem;"></p>
        <div style="display:flex; gap:0.75rem; justify-content:center;">
            <button id="printReceiptBtn" onclick="printReceipt()" class="btn-ghost" style="flex:1;">🖨️ Cetak Struk</button>
            <button onclick="closeModal()" class="btn-primary" style="flex:1;">Transaksi Baru</button>
        </div>
    </div>
</div>

@push('scripts')
<script>
let cart = {};
let lastTrxId = null;

function addToCart(id, name, price, stock) {
    if (cart[id]) {
        if (cart[id].qty >= stock) {
            alert('Stok tidak mencukupi!');
            return;
        }
        cart[id].qty++;
    } else {
        cart[id] = { id, name, price, stock, qty: 1 };
    }
    renderCart();
    document.getElementById('pcard-' + id)?.classList.add('in-cart');
}

function removeFromCart(id) {
    delete cart[id];
    document.getElementById('pcard-' + id)?.classList.remove('in-cart');
    renderCart();
}

function updateQty(id, delta) {
    if (!cart[id]) return;
    cart[id].qty += delta;
    if (cart[id].qty <= 0) {
        removeFromCart(id);
        return;
    }
    if (cart[id].qty > cart[id].stock) {
        cart[id].qty = cart[id].stock;
    }
    renderCart();
}

function clearCart() {
    Object.keys(cart).forEach(id => {
        document.getElementById('pcard-' + id)?.classList.remove('in-cart');
    });
    cart = {};
    renderCart();
}

function renderCart() {
    const container = document.getElementById('cartItems');
    const empty     = document.getElementById('emptyCart');
    const countBadge = document.getElementById('cartCount');
    const checkoutBtn = document.getElementById('checkoutBtn');

    const keys = Object.keys(cart);
    if (keys.length === 0) {
        container.style.display = 'none';
        container.innerHTML = '';
        empty.style.display = 'flex';
        countBadge.style.display = 'none';
        checkoutBtn.style.opacity = '0.4';
        checkoutBtn.style.pointerEvents = 'none';
        updateTotal();
        return;
    }

    empty.style.display = 'none';
    container.style.display = 'block';
    countBadge.textContent = keys.reduce((s, k) => s + cart[k].qty, 0);
    countBadge.style.display = 'inline-flex';
    checkoutBtn.style.opacity = '1';
    checkoutBtn.style.pointerEvents = 'auto';

    container.innerHTML = keys.map(id => {
        const item = cart[id];
        return `<div style="display:flex; align-items:center; gap:0.65rem; padding:0.7rem 0; border-bottom:1px solid rgba(217,119,6,0.08);">
            <div style="flex:1; min-width:0;">
                <p style="font-size:0.82rem; font-weight:600; color:#f5f0eb; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${item.name}</p>
                <p style="font-size:0.75rem; color:#d97706;">Rp ${formatRp(item.price)}</p>
            </div>
            <div style="display:flex; align-items:center; gap:0.4rem; flex-shrink:0;">
                <button onclick="updateQty(${id}, -1)" style="width:26px;height:26px; border-radius:6px; background:rgba(217,119,6,0.12); border:1px solid rgba(217,119,6,0.2); color:#d97706; cursor:pointer; font-weight:700; display:flex; align-items:center; justify-content:center; font-size:1rem;">−</button>
                <span style="min-width:22px; text-align:center; color:#f5f0eb; font-weight:600; font-size:0.85rem;">${item.qty}</span>
                <button onclick="updateQty(${id}, 1)" style="width:26px;height:26px; border-radius:6px; background:rgba(217,119,6,0.12); border:1px solid rgba(217,119,6,0.2); color:#d97706; cursor:pointer; font-weight:700; display:flex; align-items:center; justify-content:center; font-size:1rem;">+</button>
                <button onclick="removeFromCart(${id})" style="width:26px;height:26px; border-radius:6px; background:rgba(239,68,68,0.1); border:1px solid rgba(239,68,68,0.2); color:#f87171; cursor:pointer; display:flex; align-items:center; justify-content:center;">
                    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </button>
            </div>
        </div>`;
    }).join('');

    updateTotal();
}

function updateTotal() {
    const total = Object.values(cart).reduce((s, i) => s + i.price * i.qty, 0);
    document.getElementById('subtotalText').textContent = 'Rp ' + formatRp(total);
    document.getElementById('totalText').textContent = 'Rp ' + formatRp(total);
    calcChange();
}

function calcChange() {
    const total    = Object.values(cart).reduce((s, i) => s + i.price * i.qty, 0);
    const tendered = parseFloat(document.getElementById('amountTendered').value) || 0;
    const change   = tendered - total;
    const el = document.getElementById('changeText');
    el.textContent = 'Rp ' + formatRp(Math.max(0, change));
    el.style.color  = change >= 0 ? '#4ade80' : '#f87171';
}

function formatRp(n) {
    return Math.round(n).toLocaleString('id-ID');
}

// Payment method toggle
document.getElementById('paymentMethod').addEventListener('change', function() {
    document.getElementById('cashFields').style.display = this.value === 'cash' ? 'block' : 'none';
});

// Category filter
function filterCategory(catId) {
    document.querySelectorAll('.cat-btn').forEach(btn => {
        const active = (catId === null && btn.dataset.cat === '') || (String(catId) === btn.dataset.cat);
        btn.style.background = active ? 'rgba(217,119,6,0.15)' : 'transparent';
        btn.style.borderColor = active ? '#d97706' : 'rgba(217,119,6,0.2)';
        btn.style.color = active ? '#fbbf24' : '#9d8e80';
    });
    document.querySelectorAll('.product-card').forEach(card => {
        const match = catId === null || card.dataset.cat === String(catId);
        card.style.display = match ? 'block' : 'none';
    });
}

// Search
document.getElementById('searchInput').addEventListener('input', function() {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.product-card').forEach(card => {
        card.style.display = card.dataset.name.includes(q) ? 'block' : 'none';
    });
});

async function checkout() {
    const keys = Object.keys(cart);
    if (keys.length === 0) return;

    const method = document.getElementById('paymentMethod').value;
    const total  = Object.values(cart).reduce((s, i) => s + i.price * i.qty, 0);
    let tendered = parseFloat(document.getElementById('amountTendered').value) || 0;

    if (method !== 'cash') tendered = total;
    if (method === 'cash' && tendered < total) {
        alert('Uang yang diterima kurang dari total!');
        return;
    }

    const items = keys.map(id => ({ id: parseInt(id), qty: cart[id].qty }));

    document.getElementById('checkoutBtn').textContent = 'Memproses...';
    document.getElementById('checkoutBtn').style.opacity = '0.6';

    try {
        const res = await fetch('/transactions', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ items, amount_tendered: tendered, payment_method: method }),
        });

        const data = await res.json();

        if (data.success) {
            lastTrxId = data.transaction.id;
            document.getElementById('modalChange').textContent = 'Kembalian: Rp ' + formatRp(data.change);
            document.getElementById('modalTrxId').textContent = 'ID Transaksi: #' + String(data.transaction.id).padStart(5, '0');
            document.getElementById('successModal').style.display = 'flex';
            clearCart();
            document.getElementById('amountTendered').value = '';
        } else {
            alert(data.message || 'Terjadi kesalahan.');
        }
    } catch (e) {
        alert('Gagal menghubungi server.');
    } finally {
        document.getElementById('checkoutBtn').textContent = 'Proses Pembayaran';
        document.getElementById('checkoutBtn').style.opacity = '1';
    }
}

function closeModal() {
    document.getElementById('successModal').style.display = 'none';
    lastTrxId = null;
}

function printReceipt() {
    if (lastTrxId) {
        window.open('/transactions/' + lastTrxId + '/receipt', '_blank');
    }
}
</script>
@endpush
@endsection
