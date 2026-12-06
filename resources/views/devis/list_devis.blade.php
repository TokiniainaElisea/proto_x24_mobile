<div class="card shadow-sm my-3">

    <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">

        <h5 class="mb-0">
            <i class="bi bi-receipt-cutoff me-2"></i>
            Liste des devis
        </h5>

        <span class="badge bg-primary">
            {{ $quotes->total() }} devis
        </span>

    </div>

    <div class="card-body">

        @forelse($quotes as $quote)

            <div class="card border shadow-sm mb-3">

                {{-- ================= EN-TÊTE : RÉFÉRENCE + STATUT ================= --}}
                <div class="card-header bg-white d-flex justify-content-between align-items-center">

                    <span class="fw-semibold text-primary text-truncate">
                        <i class="bi bi-receipt me-1"></i>
                        {{ $quote->quote_reference }}
                    </span>

                    @if ($quote->status == 'En cours' || $quote->status == 'Validé')
                        <span class="badge bg-success ms-2">
                            {{ $quote->status }}
                        </span>
                    @else
                        <span class="badge bg-danger ms-2">
                            {{ $quote->status }}
                        </span>
                    @endif

                </div>

                {{-- ================= CORPS : CLIENT + DATE ================= --}}
                <div class="card-body py-2">

                    {{-- Client --}}
                    <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-person-fill text-secondary me-2"></i>
                        <span class="text-truncate">{{ $quote->client->name }}</span>
                        <span class="badge bg-secondary ms-2">
                            <i class="bi bi-person-badge-fill me-1"></i>
                            {{ $quote->client->client_number }}
                        </span>
                    </div>

                    {{-- Date --}}
                    <div class="d-flex align-items-center">
                        <i class="bi bi-calendar-event text-muted me-2"></i>
                        <span>{{ $quote->created_at->format('d/m/Y H:i') }}</span>
                    </div>

                </div>

                {{-- ================= PIED : ACTION ================= --}}
                <div class="card-footer bg-white">

                    <a href="{{ route('show_devis', $quote) }}"
                        class="btn btn-info text-white btn-sm w-100">
                        <i class="bi bi-eye-fill me-1"></i>
                        Voir les détails
                    </a>

                </div>

            </div>

        @empty

            <div class="text-center text-muted py-4">
                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                Aucun devis trouvé.
            </div>

        @endforelse

        {{-- ================= PAGINATION ================= --}}
        <div class="mt-3">
            {{ $quotes->withQueryString()->links() }}
        </div>

    </div>

</div>