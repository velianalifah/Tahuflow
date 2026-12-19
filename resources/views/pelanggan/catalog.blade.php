@extends('layouts.pelanggan')

@section('title', 'Katalog Produk — TahuFlow')
@section('page-eyebrow', 'Produk Pabrik Tahu ADR')
@section('page-title', 'Katalog Produk Tahu Segar')

@push('pelanggan-styles')
<style>
    .filter-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 11px;
        padding: 14px 18px;
        margin-bottom: 18px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .filter-tabs { display: flex; gap: 6px; flex-wrap: wrap; }
    .tab-btn {
        padding: 6px 13px; font-size: 12.5px; font-weight: 600; border-radius: 7px;
        text-decoration: none; color: #4a3728; border: 1px solid transparent; transition: all .15s;
    }
    .tab-btn:hover { background: #efe8dc; }
    .tab-btn.active { background: var(--yellow-bg); border-color: var(--yellow); color: #6b4f1d; font-weight: 700; }

    .search-form { display: flex; gap: 8px; flex-wrap: wrap; }
    .search-input {
        padding: 7px 12px; border: 1px solid var(--border); border-radius: 7px;
        font-size: 12.5px; outline: none; font-family: inherit; min-width: 220px;
    }
    .search-input:focus { border-color: var(--yellow); }

    .catalog-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(270px, 1fr));
        gap: 18px;
    }
    .cat-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 13px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        transition: transform .18s, box-shadow .18s, border-color .18s;
        animation: fadeUp 0.5s ease both;
    }
    .cat-card:hover { transform: translateY(-4px); box-shadow: 0 10px 24px rgba(59, 39, 24, 0.09); border-color: var(--yellow); }

    .cat-media {
        height: 150px;
        background: linear-gradient(135deg, #fdf9ec 0%, #f5ebd0 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        border-bottom: 1px solid var(--border);
        position: relative;
        overflow: hidden;
    }
    .cat-media img { width: 100%; height: 100%; object-fit: cover; }
    .cat-media-placeholder {
        text-align: center;
        color: #7c4d2b;
    }
    .cat-media-placeholder .badge-type {
        display: inline-block;
        padding: 6px 14px;
        border-radius: 8px;
        background: #3b2718;
        color: var(--yellow);
        font-size: 13px;
        font-weight: 800;
        letter-spacing: 0.02em;
    }
    .cat-type-pill {
        position: absolute;
        top: 10px;
        left: 10px;
        background: rgba(59, 39, 24, 0.88);
        color: var(--yellow);
        font-size: 11px;
        font-weight: 700;
        padding: 3px 9px;
        border-radius: 999px;
    }
    .cat-body { padding: 18px; flex: 1; display: flex; flex-direction: column; justify-content: space-between; }
    .cat-name { font-size: 16px; font-weight: 800; color: #3b2718; margin-bottom: 4px; }
    .cat-meta { font-size: 12px; color: var(--muted); margin-bottom: 12px; }
    .cat-price { font-size: 20px; font-weight: 800; color: #9e7b24; margin-bottom: 6px; }
    .cat-price span { font-size: 12.5px; font-weight: 500; color: var(--muted); }
    .cat-stock { font-size: 12.5px; margin-bottom: 16px; }
    .stock-ok { color: #15803d; font-weight: 700; }
    .stock-empty {
        display: inline-block; padding: 3px 9px; border-radius: 5px;
        background: #fee2e2; color: #b91c1c; border: 1px solid #fca5a5;
        font-size: 11.5px; font-weight: 700;
    }
    .cat-action-row {
        display: flex;
        gap: 8px;
        align-items: stretch;
    }
    .btn-buy {
        flex: 1;
        display: block; width: 100%; padding: 10px; border-radius: 8px;
        background: var(--yellow); color: #3b2718; font-weight: 800; font-size: 13px;
        text-align: center; text-decoration: none; transition: background .15s, transform .12s;
        border: none; cursor: pointer; font-family: inherit;
    }
    .btn-buy:hover { background: var(--yellow-dark); color: #3b2718; }
    .btn-buy:active { transform: scale(0.97); }
    .btn-buy.added { background: #16a34a; color: #ffffff; }
    .btn-buy.disabled { background: #e5e7eb; color: #78675a; cursor: not-allowed; }
    .btn-cancel-pick {
        display: none;
        padding: 10px 12px;
        border-radius: 8px;
        background: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fca5a5;
        font-weight: 700;
        font-size: 12.5px;
        cursor: pointer;
        font-family: inherit;
        white-space: nowrap;
        transition: background .15s, transform .12s;
    }
    .btn-cancel-pick.show {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .btn-cancel-pick:hover { background: #fecaca; color: #991b1b; }
    .btn-cancel-pick:active { transform: scale(0.97); }

    /* FLOATING CART BUTTON */
    @keyframes fabFloat {
        0%, 100% { transform: translateY(0); }
        50%      { transform: translateY(-5px); }
    }
    @keyframes fabBump {
        0%   { transform: scale(1); }
        35%  { transform: scale(1.22); }
        70%  { transform: scale(0.94); }
        100% { transform: scale(1); }
    }
    .fab-cart {
        position: fixed;
        right: 26px;
        bottom: 26px;
        width: 58px;
        height: 58px;
        border-radius: 50%;
        background: #3b2718;
        color: var(--yellow);
        border: 2px solid var(--yellow);
        display: flex;
        align-items: center;
        justify-content: center;
        text-decoration: none;
        box-shadow: 0 10px 24px rgba(59, 39, 24, 0.28);
        z-index: 90;
        animation: fabFloat 3s ease-in-out infinite;
        transition: background .18s, color .18s, transform .18s, box-shadow .18s;
    }
    .fab-cart.bump {
        animation: fabBump 0.42s cubic-bezier(.22, 1, .36, 1) !important;
    }
    .fab-cart:hover {
        animation: none;
        transform: translateY(-4px) scale(1.06);
        background: var(--yellow);
        color: #3b2718;
        border-color: #3b2718;
        box-shadow: 0 14px 28px rgba(59, 39, 24, 0.34);
    }
    .fab-cart-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        min-width: 22px;
        height: 22px;
        padding: 0 6px;
        border-radius: 999px;
        background: #dc2626;
        color: #ffffff;
        border: 2px solid #ffffff;
        font-size: 11px;
        font-weight: 800;
        display: none;
        align-items: center;
        justify-content: center;
        line-height: 1;
    }
    .fab-cart-badge.show { display: inline-flex; }
    .fly-cart-dot {
        position: fixed;
        width: 26px;
        height: 26px;
        border-radius: 50%;
        background: #3b2718;
        color: #ebd282;
        border: 2px solid #ebd282;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 11px;
        font-weight: 800;
        pointer-events: none;
        z-index: 9999;
        box-shadow: 0 6px 14px rgba(59, 39, 24, 0.28);
    }
    .fab-cart-tooltip {
        position: absolute;
        right: 68px;
        background: #3b2718;
        color: #ffffff;
        font-size: 12px;
        font-weight: 700;
        padding: 6px 11px;
        border-radius: 7px;
        white-space: nowrap;
        opacity: 0;
        pointer-events: none;
        transform: translateX(6px);
        transition: opacity .18s, transform .18s;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.16);
    }
    .fab-cart:hover .fab-cart-tooltip {
        opacity: 1;
        transform: translateX(0);
    }
    @media (max-width: 600px) {
        .fab-cart { right: 18px; bottom: 18px; width: 54px; height: 54px; }
        .fab-cart-tooltip { display: none; }
    }
</style>
@endpush

@section('pelanggan-content')
    <div class="filter-card">
        <div class="filter-tabs">
            <a href="{{ route('pelanggan.catalog', array_filter(['search' => $search])) }}" class="tab-btn {{ empty($jenis) ? 'active' : '' }}">
                Semua Produk
            </a>
            <a href="{{ route('pelanggan.catalog', array_filter(['jenis' => 'Tahu Putih', 'search' => $search])) }}" class="tab-btn {{ $jenis === 'Tahu Putih' ? 'active' : '' }}">
                Tahu Putih
            </a>
            <a href="{{ route('pelanggan.catalog', array_filter(['jenis' => 'Tahu Kuning', 'search' => $search])) }}" class="tab-btn {{ $jenis === 'Tahu Kuning' ? 'active' : '' }}">
                Tahu Kuning
            </a>
        </div>

        <form method="GET" action="{{ route('pelanggan.catalog') }}" class="search-form">
            @if(!empty($jenis))
                <input type="hidden" name="jenis" value="{{ $jenis }}">
            @endif
            <input type="text" name="search" class="search-input" placeholder="Cari nama produk tahu..." value="{{ $search }}">
            <button type="submit" class="btn-back">Cari</button>
        </form>
    </div>

    <div class="catalog-grid">
        @forelse($products as $product)
            @php
                $jenisLabel = stripos($product->name, 'kuning') !== false
                    ? 'Tahu Kuning'
                    : (stripos($product->name, 'putih') !== false ? 'Tahu Putih' : $product->name);
            @endphp
            <div class="cat-card">
                <div class="cat-media">
                    <span class="cat-type-pill">{{ $jenisLabel }}</span>
                    @if(!empty($product->image))
                        <img src="{{ asset($product->image) }}" alt="{{ $product->name }}">
                    @else
                        <div class="cat-media-placeholder">
                            <div class="badge-type">{{ strtoupper($jenisLabel) }}</div>
                            <div style="font-size: 11px; margin-top: 6px; color: #78675a;">Pabrik Tahu ADR</div>
                        </div>
                    @endif
                </div>
                <div class="cat-body">
                    <div>
                        <div class="cat-name">{{ $product->name }}</div>
                        <div class="cat-meta">Kode: {{ $product->code }} • Satuan: <strong>{{ ucfirst($product->unit) }}</strong></div>
                        <div class="cat-price">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                            <span>/ {{ $product->unit }}</span>
                        </div>
                        <div class="cat-stock">
                            @if($product->stock > 0)
                                <span class="stock-ok">Stok Siap Jual: {{ number_format($product->stock, 0, ',', '.') }} {{ $product->unit }}</span>
                            @else
                                <span class="stock-empty">Stok Sedang Habis</span>
                            @endif
                        </div>
                    </div>

                    @if($product->stock > 0)
                        <div class="cat-action-row">
                            <button type="button"
                                class="btn-buy"
                                data-product-id="{{ $product->id }}"
                                data-product-name="{{ $product->name }}"
                                data-product-stock="{{ (int) $product->stock }}"
                                onclick="addToCartFromCatalog(this)">
                                Pilih
                            </button>
                            <button type="button"
                                class="btn-cancel-pick"
                                data-cancel-product-id="{{ $product->id }}"
                                onclick="removeFromCartCatalog({{ $product->id }})"
                                title="Batalkan pilihan produk ini">
                                Batal
                            </button>
                        </div>
                    @else
                        <span class="btn-buy disabled">Produk Sedang Habis</span>
                    @endif
                </div>
            </div>
        @empty
            <div style="grid-column: 1 / -1; background: var(--white); border: 1px solid var(--border); border-radius: 12px; padding: 36px; text-align: center; color: var(--muted);">
                Tidak ada produk aktif yang sesuai dengan pencarian Anda saat ini.
            </div>
        @endforelse
    </div>

    <a href="{{ route('pelanggan.orderForm') }}" class="fab-cart" id="fabCartBtn" title="Buat Pesanan" aria-label="Buat Pesanan">
        <span class="fab-cart-tooltip" id="fabCartTooltip">Buat Pesanan</span>
        <span class="fab-cart-badge" id="fabCartBadge">0</span>
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="9" cy="21" r="1"></circle>
            <circle cx="20" cy="21" r="1"></circle>
            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
        </svg>
    </a>
@endsection

@push('pelanggan-scripts')
<script>
const CART_STORAGE_KEY = 'tahuflow_cart';

function readCatalogCart() {
    try {
        const raw = localStorage.getItem(CART_STORAGE_KEY);
        const parsed = raw ? JSON.parse(raw) : [];
        return Array.isArray(parsed) ? parsed : [];
    } catch (e) {
        return [];
    }
}

function saveCatalogCart(cart) {
    try {
        if (!Array.isArray(cart) || cart.length === 0) {
            localStorage.removeItem(CART_STORAGE_KEY);
        } else {
            localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(cart));
        }
    } catch (e) {
        // Ignore storage errors
    }
}

function syncCartBadgeAndButtons() {
    const cart = readCatalogCart();
    const totalQty = cart.reduce((sum, item) => sum + (Number(item.qty) || 0), 0);

    const badge = document.getElementById('fabCartBadge');
    const tooltip = document.getElementById('fabCartTooltip');
    if (badge) {
        badge.textContent = totalQty;
        badge.classList.toggle('show', totalQty > 0);
    }
    if (tooltip) {
        tooltip.textContent = totalQty > 0 ? 'Buat Pesanan (' + totalQty + ')' : 'Buat Pesanan';
    }

    document.querySelectorAll('.btn-buy[data-product-id]').forEach(function (btn) {
        const pid = Number(btn.getAttribute('data-product-id'));
        const found = cart.find(it => Number(it.product_id) === pid);
        const isInCart = Boolean(found && found.qty > 0);

        if (!btn.classList.contains('added')) {
            btn.textContent = isInCart ? 'Pilih (' + found.qty + ' di keranjang)' : 'Pilih';
        }

        const cancelBtn = document.querySelector('.btn-cancel-pick[data-cancel-product-id="' + pid + '"]');
        if (cancelBtn) {
            cancelBtn.classList.toggle('show', isInCart);
        }
    });
}

function removeFromCartCatalog(productId) {
    const cart = readCatalogCart().filter(it => Number(it.product_id) !== Number(productId));
    saveCatalogCart(cart);

    const pickBtn = document.querySelector('.btn-buy[data-product-id="' + productId + '"]');
    if (pickBtn) {
        pickBtn.classList.remove('added');
    }

    const cartBtn = document.getElementById('fabCartBtn');
    if (cartBtn) {
        cartBtn.classList.remove('bump');
        void cartBtn.offsetWidth;
        cartBtn.classList.add('bump');
        setTimeout(() => cartBtn.classList.remove('bump'), 450);
    }

    syncCartBadgeAndButtons();
}

function animateFlyToCart(sourceBtn, onArrive) {
    const cartBtn = document.getElementById('fabCartBtn');
    if (!cartBtn) {
        onArrive();
        return;
    }

    const srcRect = sourceBtn.getBoundingClientRect();
    const dstRect = cartBtn.getBoundingClientRect();

    const startX = srcRect.left + srcRect.width / 2 - 13;
    const startY = srcRect.top + srcRect.height / 2 - 13;
    const endX = dstRect.left + dstRect.width / 2 - 13;
    const endY = dstRect.top + dstRect.height / 2 - 13;

    const flyer = document.createElement('div');
    flyer.className = 'fly-cart-dot';
    flyer.textContent = '+1';
    flyer.style.left = startX + 'px';
    flyer.style.top = startY + 'px';
    document.body.appendChild(flyer);

    if (typeof flyer.animate === 'function') {
        const midX = (startX + endX) / 2;
        const midY = Math.min(startY, endY) - 65;

        const anim = flyer.animate([
            { transform: 'translate(0, 0) scale(1)', opacity: 1 },
            { transform: 'translate(' + (midX - startX) + 'px, ' + (midY - startY) + 'px) scale(1.12)', opacity: 0.95, offset: 0.45 },
            { transform: 'translate(' + (endX - startX) + 'px, ' + (endY - startY) + 'px) scale(0.45)', opacity: 0.25 }
        ], {
            duration: 520,
            easing: 'cubic-bezier(.22, 1, .36, 1)'
        });

        anim.onfinish = function () {
            flyer.remove();
            onArrive();
        };
    } else {
        flyer.remove();
        onArrive();
    }
}

function addToCartFromCatalog(btn) {
    const productId = Number(btn.getAttribute('data-product-id'));
    const productName = btn.getAttribute('data-product-name') || 'Produk Tahu';
    const maxStock = Number(btn.getAttribute('data-product-stock') || 0);

    const cart = readCatalogCart();
    const existing = cart.find(it => Number(it.product_id) === productId);
    const nextQty = existing ? (Number(existing.qty) || 0) + 1 : 1;

    if (maxStock > 0 && nextQty > maxStock) {
        alert('Jumlah pilihan untuk ' + productName + ' sudah mencapai batas stok tersedia (' + maxStock + ').');
        return;
    }

    if (existing) {
        existing.qty = nextQty;
    } else {
        cart.push({ product_id: productId, qty: 1 });
    }
    saveCatalogCart(cart);

    btn.classList.add('added');
    btn.textContent = '✓ Ditambahkan';
    setTimeout(function () {
        btn.classList.remove('added');
        syncCartBadgeAndButtons();
    }, 850);

    animateFlyToCart(btn, function () {
        const cartBtn = document.getElementById('fabCartBtn');
        if (cartBtn) {
            cartBtn.classList.remove('bump');
            void cartBtn.offsetWidth;
            cartBtn.classList.add('bump');
            setTimeout(() => cartBtn.classList.remove('bump'), 450);
        }
        syncCartBadgeAndButtons();
    });
}

document.addEventListener('DOMContentLoaded', syncCartBadgeAndButtons);
</script>
@endpush
