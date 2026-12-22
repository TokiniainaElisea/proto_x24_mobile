@extends('layout')
@section('content')
    <div class="container">
        <div id="app">
            <Invoice :sale='@json($sale)' :company='@json($company)'> </Invoice>
        </div>
    </div>
@endsection
