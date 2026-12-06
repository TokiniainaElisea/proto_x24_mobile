<div class="card border-0 shadow-sm">
    <div class="card-header border-0 bg-dark text-light">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1">
                    <i class="bi bi-wallet2 text-primary me-2"></i>
                    Liste des dépenses
                </h5>
            </div>

            <span class="badge text-bg-primary rounded-pill">
                {{ $expenses->count() }} dépense(s)
            </span>
        </div>
    </div>

    <div class="card-body p-2 p-md-3">

        @if ($expenses->isEmpty())

            <div class="text-center py-5">
                <i class="bi bi-wallet2 fs-1 text-body-secondary"></i>

                <h6 class="fw-bold mt-3 mb-1">
                    Aucune dépense
                </h6>

                <p class="text-body-secondary mb-0">
                    Aucune dépense n'a encore été enregistrée.
                </p>
            </div>

        @else

            @foreach ($expenses as $expense)

                <div class="card border shadow-sm mb-3">

                    {{-- ================= EN-TÊTE : LIBELLÉ + ID + TYPE ================= --}}
                    <div class="card-header bg-white d-flex align-items-center">

                        <div class="bg-primary-subtle text-primary rounded p-2 me-3">
                            <i class="bi bi-receipt"></i>
                        </div>

                        <div class="flex-grow-1 overflow-hidden">

                            <div class="fw-semibold text-truncate">
                                {{ $expense->label }}
                            </div>

                            <small class="text-body-secondary">
                                #{{ $expense->id }}
                            </small>

                        </div>

                        @if ($expense->type)
                            <span class="badge text-bg-secondary ms-2">
                                {{ $expense->type }}
                            </span>
                        @endif

                    </div>

                    {{-- ================= CORPS : MONTANT + NOTE ================= --}}
                    <div class="card-body py-2">

                        {{-- Montant --}}
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-cash-stack text-danger me-2"></i>
                            <span class="fw-bold text-danger">
                                - {{ number_format($expense->amount, 0, ',', ' ') }} Ar
                            </span>
                        </div>

                        {{-- Note --}}
                        @if ($expense->note)
                            <div class="d-flex align-items-start">
                                <i class="bi bi-sticky text-body-secondary me-2 mt-1"></i>
                                <span class="text-body-secondary small">
                                    {{ $expense->note }}
                                </span>
                            </div>
                        @endif

                    </div>

                    {{-- ================= PIED : ACTIONS ================= --}}
                    <div class="card-footer bg-white">

                        <div class="d-flex gap-2">

                            {{-- Modifier --}}
                            <button type="button" class="btn btn-sm btn-outline-warning flex-fill" title="Modifier"
                                data-bs-toggle="modal" data-bs-target="{{ '#editExpenseModal'.$expense->id }}">
                                <i class="bi bi-pencil-square"></i>
                            </button>

                            {{-- Supprimer --}}
                            <form action="{{ route('expense_destroy', $expense) }}" method="POST" class="flex-fill"
                                onsubmit="return confirm('Voulez-vous vraiment supprimer cette dépense ?');">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-sm btn-outline-danger w-100"
                                    title="Supprimer">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>

                        </div>

                        @include('expenses.edit_expense', [
                            'id' => 'editExpenseModal'.$expense->id,
                            'expense' => $expense
                        ])

                    </div>

                </div>

            @endforeach

            {{-- ================= PAGINATION ================= --}}
            <div class="mt-3">
                {{ $expenses->links() }}
            </div>

        @endif

    </div>
</div>