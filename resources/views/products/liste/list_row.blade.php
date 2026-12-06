<div class="row mb-3">

    @forelse($products as $product)

        <div class="col-12 mb-3">

            <div class="card border shadow-sm">

                {{-- ================= EN-TÊTE : PHOTO + NOM + PRIX ================= --}}
                <div class="card-header bg-white d-flex align-items-center">

                    {{-- PHOTO --}}
                    <button class="btn p-0 border-0 me-3" data-bs-toggle="modal"
                        data-bs-target="{{ '#product_' . $product->id }}">

                        <img src="{{ $product->image_path ? asset($product->image_path) : asset('uploads/product/sans.png') }}"
                            class="rounded border shadow-sm" width="60" height="60"
                            style="object-fit: cover;" alt="Produit">

                    </button>

                    @include('products.liste.image_product', [
                        'id' => $product->id,
                        'image_link' => $product->image_path
                            ? asset($product->image_path)
                            : asset('uploads/product/sans.png'),
                        'product_name' => $product->name_product,
                    ])

                    {{-- NOM + PRIX --}}
                    <div class="flex-grow-1 overflow-hidden">

                        <div class="fw-semibold text-truncate">
                            {{ $product->name_product }}
                        </div>

                        <span class="text-success fw-bold">
                            {{ number_format($product->price, 0, ',', ' ') }} Ar
                        </span>

                    </div>

                </div>

                {{-- ================= CORPS : STOCK ================= --}}
                <div class="card-body py-2 d-flex justify-content-between align-items-center">

                    <span class="text-muted small">
                        <i class="bi bi-box-seam me-1"></i>
                        Stock
                    </span>

                    @if ($product->mouvement->sum('in_stock') > 0)
                        <span class="badge bg-success">
                            <i class="bi bi-box-seam me-1"></i>
                            {{ $product->mouvement->sum('in_stock') }}
                        </span>
                    @else
                        <span class="badge bg-danger">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i>
                            Rupture
                        </span>
                    @endif

                </div>

                {{-- ================= PIED : ACTIONS ================= --}}
                <div class="card-footer bg-white">

                    <div class="d-flex gap-2">

                        <a href="{{ route('modify_product', $product) }}"
                            class="btn btn-warning btn-sm flex-fill" title="Modifier">
                            <i class="bi bi-pencil-square me-1"></i>
                            Modifier
                        </a>

                        <a href="{{ route('show_product', $product) }}"
                            class="btn btn-info text-white btn-sm flex-fill" title="Voir">
                            <i class="bi bi-eye-fill me-1"></i>
                            Voir
                        </a>

                    </div>

                </div>

            </div>

        </div>

    @empty

        <div class="col-12">
            <div class="text-center text-muted py-4">
                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                Aucun produit trouvé.
            </div>
        </div>

    @endforelse

    {{-- ================= PAGINATION ================= --}}
    <div class="col-12 mt-3">
        {{ $products->withQueryString()->links() }}
    </div>

</div>