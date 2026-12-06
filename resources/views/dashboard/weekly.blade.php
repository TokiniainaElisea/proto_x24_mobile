<div class="card shadow-sm border-0">

    {{-- ================= HEADER ================= --}}
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">

        <h5 class="mb-0">
            <i class="bi bi-clock-history me-2"></i>
            Dernières ventes
        </h5>

        <span class="badge bg-primary">
            {{ $sales->total() }} vente(s)
        </span>

    </div>


    {{-- ================= BODY ================= --}}
    <div class="card-body">

        @forelse($sales as $sale)

            <div class="card border shadow-sm mb-3">

                {{-- ================= EN-TÊTE : RÉFÉRENCE + TOTAL ================= --}}
                <div class="card-header bg-white d-flex justify-content-between align-items-center">

                    <span class="fw-semibold text-primary text-truncate">
                        <i class="bi bi-receipt me-1"></i>
                        {{ $sale->sale_reference }}
                    </span>

                    <span class="badge bg-success ms-2">
                        {{ number_format($sale->total_price, 0, ',', ' ') }} Ar
                    </span>

                </div>

                {{-- ================= CORPS : CLIENT + DATE ================= --}}
                <div class="card-body py-2">

                    {{-- Client --}}
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-person-circle text-secondary me-2"></i>
                        <span class="text-truncate">
                            {{ $sale->client->name }} {{ $sale->client->firstname }}
                        </span>
                    </div>

                    {{-- Date --}}
                    <div class="d-flex align-items-center">
                        <i class="bi bi-calendar-event text-muted me-2"></i>
                        <span>{{ $sale->created_at->format('d/m/Y H:i') }}</span>
                    </div>

                </div>

                {{-- ================= PIED : ACTION ================= --}}
                <div class="card-footer bg-white">

                    <a href="{{ route('show_vente', $sale) }}"
                        class="btn btn-info text-white btn-sm w-100" title="Voir la vente">
                        <i class="bi bi-eye-fill me-1"></i>
                        Voir la vente
                    </a>

                </div>

            </div>

        @empty

            <div class="text-center py-5 text-muted">
                <i class="bi bi-cart-x fs-1 d-block mb-2"></i>
                Aucune vente enregistrée.
            </div>

        @endforelse


        {{-- ================= PAGINATION ================= --}}
        <div class="mt-3">
            {{ $sales->links() }}
        </div>

    </div>

</div>