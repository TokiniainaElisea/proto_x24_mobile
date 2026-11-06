@extends('layout')

@section('content')
    <div class="container">

        @if (session('success'))
            <div class="card-body bg-success text-light mb-2">
                {{ session('success') }}
            </div>
        @endif
        @if (session('failure'))
            <div class="card-body bg-danger text-light mb-2">
                {{ session('failure') }}
            </div>
        @endif

        {{-- En-tête --}}
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2 class="fw-bold mb-1">

                    <i class="bi bi-cart-plus-fill text-success me-2"></i>
                    Nouveau devis

                </h2>

            </div>

            <a href="{{ route('devis') }}" class="btn btn-outline-secondary">

                <i class="bi bi-arrow-left me-1"></i>

            </a>

        </div>


        {{-- Création de la commande --}}
        <livewire:devis-page />

    </div>
@endsection
