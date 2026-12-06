<div class="row">

    <div class="col-12">

        <div class="card border-0 shadow-sm">

            {{-- ================================================= --}}
            {{-- HEADER                                             --}}
            {{-- ================================================= --}}

            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">

                <div class="d-flex align-items-center">

                    <i class="bi bi-people-fill text-primary fs-5 me-2"></i>

                    <span class="fw-semibold">
                        Liste des clients
                    </span>

                </div>

                <span class="badge bg-primary">
                    {{ $clients->total() }} client(s)
                </span>

            </div>


            {{-- ================================================= --}}
            {{-- CARDS (MOBILE)                                     --}}
            {{-- ================================================= --}}

            <div class="card-body p-2 p-md-3">

                @forelse ($clients as $client)

                    <div class="card border shadow-sm mb-3">

                        {{-- ================= EN-TÊTE : N° + NOM + PRÉNOM ================= --}}
                        <div class="card-header bg-white d-flex justify-content-between align-items-center">

                            <div class="overflow-hidden">

                                <div class="fw-semibold text-truncate">
                                    {{ $client->name }} {{ $client->firstname }}
                                </div>

                                <small class="text-muted">
                                    <i class="bi bi-person-vcard me-1"></i>
                                    {{ $client->client_number }}
                                </small>

                            </div>

                            <span class="badge bg-light text-dark border ms-2">
                                #{{ $client->id }}
                            </span>

                        </div>

                        {{-- ================= CORPS : TÉLÉPHONE + VILLE + ADRESSE ================= --}}
                        <div class="card-body py-2">

                            {{-- TÉLÉPHONE --}}
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-telephone-fill text-success me-2"></i>

                                @if ($client->phone)
                                    <span>{{ '0' . $client->phone }}</span>
                                @else
                                    <span class="text-muted">Indisponible</span>
                                @endif
                            </div>

                            {{-- VILLE --}}
                            <div class="d-flex align-items-center mb-2">
                                <i class="bi bi-geo-alt-fill text-danger me-2"></i>

                                @if ($client->town)
                                    <span>{{ $client->town }}</span>
                                @else
                                    <span class="text-muted">Indisponible</span>
                                @endif
                            </div>

                            {{-- ADRESSE --}}
                            <div class="d-flex align-items-start">
                                <i class="bi bi-house-door-fill text-body-secondary me-2 mt-1"></i>

                                @if ($client->adress)
                                    <span class="small">{{ $client->adress }}</span>
                                @else
                                    <span class="text-muted">Indisponible</span>
                                @endif
                            </div>

                        </div>

                        {{-- ================= PIED : ACTIONS ================= --}}
                        <div class="card-footer bg-white">

                            <div class="d-flex gap-2">

                                {{-- Modifier --}}
                                <button type="button" class="btn btn-sm btn-warning flex-fill"
                                    data-bs-target="{{ '#client_' . $client->id }}"
                                    data-bs-toggle="modal" title="Modifier">
                                    <i class="bi bi-pencil-square"></i>
                                </button>

                                {{-- Supprimer --}}
                                <button type="button" class="btn btn-sm btn-danger flex-fill"
                                    data-bs-target="{{ '#delete_client' . $client->id }}"
                                    data-bs-toggle="modal" title="Supprimer">
                                    <i class="bi bi-trash3-fill"></i>
                                </button>

                                {{-- Voir --}}
                                <a href="{{ route('show_client', $client->id) }}"
                                    class="btn btn-sm btn-info flex-fill" title="Voir">
                                    <i class="bi bi-eye"></i>
                                </a>

                            </div>

                            {{-- Modals --}}
                            @include('clients.parts.update_client', [
                                'id' => 'client_' . $client->id,
                                'client' => $client,
                            ])

                            @include('clients.parts.delete_client', [
                                'id' => 'delete_client' . $client->id,
                                'client' => $client,
                            ])

                        </div>

                    </div>

                @empty

                    <div class="text-center py-5">

                        <i class="bi bi-person-x text-muted fs-1"></i>

                        <h6 class="fw-bold mt-3">
                            Aucun client trouvé
                        </h6>

                        <small class="text-muted">
                            Aucun client n'est actuellement enregistré.
                        </small>

                    </div>

                @endforelse

            </div>

        </div>


        {{-- ================================================= --}}
        {{-- PAGINATION                                         --}}
        {{-- ================================================= --}}

        <div class="d-flex justify-content-center mt-3">

            {{ $clients->links() }}

        </div>

    </div>

</div>