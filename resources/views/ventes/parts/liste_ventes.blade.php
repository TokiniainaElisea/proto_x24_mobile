<div class="card shadow-sm my-3">

    {{-- ================= HEADER ================= --}}
    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">

        <h5 class="mb-0">
            <i class="bi bi-receipt-cutoff me-2"></i>
            Liste des ventes
        </h5>

        <span class="badge bg-primary">
            {{ $sales->total() }} vente(s)
        </span>

    </div>


    {{-- ================= BODY ================= --}}
    <div class="card-body">

        @forelse($sales as $sale)

            <div class="card border shadow-sm mb-3">

                {{-- En-tête : référence + numéro client --}}
                <div class="card-header bg-white d-flex justify-content-between align-items-center">

                    <span class="fw-semibold text-primary">
                        <i class="bi bi-receipt me-1"></i>
                        {{ $sale->sale_reference }}
                    </span>

                    <span class="badge bg-secondary">
                        <i class="bi bi-person-badge-fill me-1"></i>
                        {{ $sale->client->client_number }}
                    </span>

                </div>

                {{-- Corps : nom, date, total --}}
                <div class="card-body py-2">

                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-person-fill text-secondary me-2"></i>
                        <span class="text-truncate">{{ $sale->client->name }}</span>
                    </div>

                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-calendar-event text-muted me-2"></i>
                        <span>{{ $sale->created_at->format('d/m/Y H:i') }}</span>
                    </div>

                    <div class="d-flex align-items-center">
                        <i class="bi bi-cash-coin text-success me-2"></i>
                        <span class="badge bg-success">
                            {{ number_format($sale->total_price, 0, ',', ' ') }} Ar
                        </span>
                    </div>

                </div>

                {{-- Pied : bouton --}}
                <div class="card-footer bg-white">
                    <a href="{{ route('show_vente', $sale) }}"
                        class="btn btn-info btn-sm text-white w-100">
                        <i class="bi bi-eye-fill me-1"></i>
                        Voir les détails
                    </a>
                </div>

            </div>

        @empty

            <div class="text-center text-muted py-4">
                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                Aucune vente trouvée.
            </div>

        @endforelse

        {{-- ================= PAGINATION ================= --}}
        <div class="mt-3">
            {{ $sales->withQueryString()->links() }}
        </div>

    </div>

</div>