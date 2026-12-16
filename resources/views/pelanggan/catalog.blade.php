@extends('layouts.pelanggan')

@section('title', 'Katalog Produk — TahuFlow')
@section('page-eyebrow', 'Produk Pabrik Tahu ADR')
@section('page-title', 'Katalog Produk Tahu Segar')

@section('topbar-actions')
    <a href="{{ route('pelanggan.orderForm') }}" class="btn-primary-pelanggan">+ Buat Pesanan</a>
@endsection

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
    .btn-buy {
        display: block; width: 100%; padding: 10px; border-radius: 8px;
        background: var(--yellow); color: #3b2718; font-weight: 800; font-size: 13px;
        text-align: center; text-decoration: none; transition: background .15s;
    }
    .btn-buy:hover { background: var(--yellow-dark); color: #3b2718; }
    .btn-buy.disabled { background: #e5e7eb; color: #78675a; cursor: not-allowed; }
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
                        <a href="{{ route('pelanggan.orderForm', ['product_id' => $product->id]) }}" class="btn-buy">
                            Pilih &amp; Pesan Produk
                        </a>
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
@endsection
