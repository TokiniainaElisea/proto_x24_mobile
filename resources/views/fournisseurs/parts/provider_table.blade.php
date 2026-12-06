<div class="row">

    <div class="col-12">

        <div class="card shadow-sm border-0">

            {{-- ================================================= --}}
            {{-- HEADER                                             --}}
            {{-- ================================================= --}}

            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">

                <h5 class="mb-0">
                    <i class="bi bi-truck me-2"></i>
                    Liste
                </h5>

                <span class="badge bg-primary">
                    {{ $providers->count() }} fournisseur(s)
                </span>

            </div>


            {{-- ================================================= --}}
            {{-- CARDS (MOBILE)                                     --}}
            {{-- ================================================= --}}

            <div class="card-body p-2 p-md-3">

                @forelse ($providers as $provider)

                    <div class="card border shadow-sm mb-3">

                        {{-- ================= EN-TÊTE : ICÔNE + NOM + ID ================= --}}
                        <div class="card-header bg-white d-flex align-items-center">

                            <div class="text-primary rounded-circle d-flex align-items-center justify-content-center me-3"
                                style="width: 42px; height: 42px; background-color: rgba(13, 110, 253, 0.1); flex-shrink: 0;">

                                <i class="bi bi-building fs-5"></i>

                            </div>

                            <div class="overflow-hidden">

                                <div class="fw-semibold text-truncate">
                                    {{ $provider->name_provider }}
                                </div>

                                <small class="text-muted">
                                    Fournisseur #{{ $provider->id }}
                                </small>

                            </div>

                        </div>

                        {{-- ================= CORPS : EMAIL + TÉLÉPHONE ================= --}}
                        <div class="card-body py-2">

                            {{-- EMAIL --}}
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-envelope-fill text-primary me-2"></i>

                                @if ($provider->mail)
                                    <a href="mailto:{{ $provider->mail }}"
                                        class="text-decoration-none text-truncate">
                                        {{ $provider->mail }}
                                    </a>
                                @else
                                    <span class="text-muted">Non renseigné</span>
                                @endif
                            </div>

                            {{-- TÉLÉPHONE --}}
                            <div class="d-flex align-items-center">
                                <i class="bi bi-telephone-fill text-success me-2"></i>

                                @if ($provider->phone)
                                    <span>{{ '0' . $provider->phone }}</span>
                                @else
                                    <span class="text-muted">Non renseigné</span>
                                @endif
                            </div>

                        </div>

                        {{-- ================= PIED : ACTIONS ================= --}}
                        <div class="card-footer bg-white">

                            <div class="d-flex gap-2">

                                <a href="{{ route('edit_provider', $provider->id) }}"
                                    class="btn btn-warning btn-sm flex-fill" title="Modifier">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <button type="button" class="btn btn-danger btn-sm flex-fill" title="Supprimer"
                                    data-bs-target="{{ '#delete_provider' . $provider->id }}"
                                    data-bs-toggle="modal">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>

                                <a href="{{ route('show_provider', $provider->id) }}"
                                    class="btn btn-info text-white btn-sm flex-fill" title="Voir">
                                    <i class="bi bi-eye-fill"></i>
                                </a>

                            </div>

                            {{-- MODAL DELETE --}}
                            @include('fournisseurs.parts.delete', [
                                'id' => $provider->id,
                                'provider' => $provider,
                            ])

                        </div>

                    </div>

                @empty

                    <div class="text-center text-muted py-5">
                        <i class="bi bi-truck fs-1 d-block mb-2"></i>
                        Aucun fournisseur enregistré.
                    </div>

                @endforelse

            </div>

        </div>

    </div>

</div>