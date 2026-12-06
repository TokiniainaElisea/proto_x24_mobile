@extends('layout')

@section('title', 'Détails de la vente')

@section('content')

    <div class="container">

        {{-- En-tête --}}
        <div class="d-flex justify-content-between align-items-center mb-2 my-2">

            <div>

                <h2 class="fw-bold mb-0">
                    <i class="bi bi-receipt-cutoff text-primary me-2"></i>
                    Détails de la vente
                </h2>

                <small class="text-muted">
                    Commande : <strong>{{ $sale->sale_reference }}</strong>
                </small>
                <a href="{{ route('downloadInvoice', $sale) }}" class="btn text-info"> <i class="bi bi-download"></i> Facture </a>
            </div>

            <a href="{{ url()->previous() }}" class="btn btn-outline-warning mb-2">
                <i class="bi bi-arrow-left"></i>
                Retour
            </a>

        </div>


        {{-- Informations principales --}}
        <div class="row mb-3">

            {{-- Client --}}
            <div class="col-md-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-dark text-white">
                        <i class="bi bi-person-fill text-primary me-2"></i>
                        Informations du client
                    </div>

                    <div class="card-body">

                        <div class="d-flex justify-content-between mb-3">

                            <div>
                                <small class="text-muted d-block">
                                    Nom
                                </small>

                                <strong>
                                    {{ $sale->client->name ?? 'Non défini' }}
                                    {{ $sale->client->firstname ?? '' }}
                                </strong>
                            </div>

                            <div class="text-end">

                                <small class="text-muted d-block">
                                    N° client
                                </small>

                                <strong>
                                    {{ $sale->client->client_number ?? 'Non défini' }}
                                </strong>

                            </div>

                        </div>


                        <div class="d-flex justify-content-between mb-3">

                            <div>
                                <small class="text-muted d-block">
                                    Téléphone
                                </small>

                                <span>
                                    <i class="bi bi-telephone text-success me-1"></i>
                                    {{ $sale->client->phone ? '0' . $sale->client->phone : 'Indisponible' }}
                                </span>
                            </div>

                            <div class="text-end">

                                <small class="text-muted d-block">
                                    Ville
                                </small>

                                <span>
                                    <i class="bi bi-geo-alt text-danger me-1"></i>
                                    {{ $sale->client->town ?? 'Indisponible' }}
                                </span>

                            </div>

                        </div>


                        <div>

                            <small class="text-muted d-block">
                                Adresse
                            </small>

                            <span>
                                {{ $sale->client->adress ?? 'Indisponible' }}
                            </span>

                        </div>

                    </div>

                </div>

            </div>


            {{-- Résumé vente --}}
            <div class="col-md-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-dark text-white">
                        <i class="bi bi-info-circle-fill text-info me-2"></i>
                        Informations sur la vente
                    </div>

                    <div class="card-body">

                        <div class="d-flex justify-content-between mb-3">

                            <div>
                                <small class="text-muted d-block">
                                    N° de commande
                                </small>

                                <strong>
                                    {{ $sale->sale_reference }}
                                </strong>
                            </div>

                            <div class="text-end">

                                <small class="text-muted d-block">
                                    Date
                                </small>

                                <strong>
                                    {{ $sale->created_at }}
                                </strong>

                            </div>

                        </div>


                        <div class="d-flex justify-content-between mb-3">

                            <div>
                                <small class="text-muted d-block">
                                    Mode de paiement
                                </small>

                                <span class="badge bg-primary">
                                    <i class="bi bi-credit-card me-1"></i>
                                    {{ $sale->payment_method ?? 'Non défini' }}
                                </span>
                            </div>

                            <div class="text-end">

                                <small class="text-muted d-block">
                                    Nombre de produits
                                </small>

                                <strong>
                                    {{ $sale->saledetail->sum('quantity') }}
                                </strong>

                                <small class="text-muted">
                                    article(s)
                                </small>

                            </div>

                        </div>


                        <div class="d-flex justify-content-between align-items-center">

                            <span class="fw-semibold">
                                Total de la vente
                            </span>

                            <span class="badge bg-success fs-5">
                                {{ number_format($sale->total_price, 0, ',', ' ') }} Ar
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Produits --}}
        <div class="card border-0 shadow-sm mb-3">

    <div class="card-header bg-dark text-white">
        <i class="bi bi-cart-check-fill text-success me-2"></i>
        Produits de la commande
    </div>

    <div class="card-body">

        @foreach ($sale->saledetail as $detail)

            <div class="card border shadow-sm mb-3">

                {{-- ================= EN-TÊTE : PHOTO + NOM + RÉFÉRENCE ================= --}}
                <div class="card-header bg-white d-flex align-items-center">

                    @if ($detail->product->image_path ?? false)
                        <img src="{{ asset($detail->product->image_path) }}" alt="product"
                            class="rounded me-3" width="50" height="50" style="object-fit: cover;">
                    @else
                        <div class="bg-light rounded d-flex align-items-center justify-content-center me-3"
                            style="width: 50px; height: 50px; flex-shrink: 0;">
                            <i class="bi bi-box text-muted"></i>
                        </div>
                    @endif

                    <div class="overflow-hidden">

                        <div class="fw-semibold text-truncate">
                            {{ $detail->product->name_product ?? 'Produit supprimé' }}
                        </div>

                        <small class="text-muted">
                            <i class="bi bi-upc-scan me-1"></i>
                            {{ $detail->product->reference ?? '---' }}
                        </small>

                    </div>

                </div>

                {{-- ================= CORPS : PU + QTÉ + TOTAL ================= --}}
                <div class="card-body py-2">

                    {{-- Prix unitaire --}}
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">
                            <i class="bi bi-tag-fill me-1"></i>
                            Prix unitaire
                        </span>
                        <span class="fw-semibold">
                            {{ number_format($detail->price ?? $detail->product->price, 0, ',', ' ') }} Ar
                        </span>
                    </div>

                    {{-- Quantité --}}
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="text-muted small">
                            <i class="bi bi-boxes me-1"></i>
                            Quantité
                        </span>
                        <span class="badge bg-info text-dark">
                            {{ $detail->quantity }}
                        </span>
                    </div>

                    {{-- Séparateur --}}
                    <hr class="my-2">

                    {{-- Total --}}
                    <div class="d-flex justify-content-between align-items-center">
                        <span class="fw-semibold">
                            <i class="bi bi-calculator me-1"></i>
                            Total
                        </span>
                        <span class="fw-bold text-success">
                            {{ number_format(($detail->price ?? $detail->product->price) * $detail->quantity, 0, ',', ' ') }} Ar
                        </span>
                    </div>

                </div>

            </div>

        @endforeach

    </div>

</div>


        {{-- Partie financière --}}
        <div class="row mb-3">

            {{-- Remise --}}
            <div class="col-md-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-dark text-white">
                        <i class="bi bi-percent text-warning me-2"></i>
                        Remise
                    </div>

                    <div class="card-body">

                        @if (($sale->discount ?? 0) > 0)
                            <div class="d-flex justify-content-between align-items-center">

                                <span>
                                    Remise appliquée
                                </span>

                                <span class="badge bg-warning text-dark fs-6">
                                    {{ $sale->discount }} %
                                </span>

                            </div>
                        @else
                            <div class="text-muted">

                                <i class="bi bi-dash-circle me-1"></i>
                                Aucune remise appliquée.

                            </div>
                        @endif

                    </div>

                </div>

            </div>


            {{-- Paiement / total --}}
            <div class="col-md-6">

                <div class="card border-0 shadow-sm h-100">

                    <div class="card-header bg-dark text-white">
                        <i class="bi bi-cash-stack text-success me-2"></i>
                        Résumé financier
                    </div>

                    <div class="card-body">

                        <div class="d-flex justify-content-between mb-2">

                            <span>
                                Sous-total
                            </span>

                            <strong>
                                {{ number_format(
                                    $sale->saledetail->sum(function ($detail) {
                                        return ($detail->price ?? $detail->product->price) * $detail->quantity;
                                    }),
                                    0,
                                    ',',
                                    ' ',
                                ) }}
                                Ar
                            </strong>

                        </div>

                        <div class="d-flex justify-content-between mb-2">

                            <span>
                                Remise
                            </span>

                            <strong class="text-danger">

                                - {{ $sale->discount ?? 0 }} %

                            </strong>

                        </div>

                        <hr>

                        <div class="d-flex justify-content-between align-items-center">

                            <strong>
                                Total payé
                            </strong>

                            <span class="badge bg-success fs-5">
                                {{ number_format($sale->total_price, 0, ',', ' ') }} Ar
                            </span>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- Note --}}
        <div class="card border-0 shadow-sm mb-4">

            <div class="card-header bg-dark text-white">
                <i class="bi bi-chat-left-text-fill text-info me-2"></i>
                Note de la vente
            </div>

            <div class="card-body">

                @if (!empty($sale->note))
                    <div class="alert alert-light border mb-0">

                        <i class="bi bi-quote text-primary me-2"></i>

                        {{ $sale->note }}

                    </div>
                @else
                    <span class="text-muted">
                        <i class="bi bi-dash-circle me-1"></i>
                        Aucune note pour cette vente.
                    </span>
                @endif

            </div>

        </div>

    </div>

@endsection
