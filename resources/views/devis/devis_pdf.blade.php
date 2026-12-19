@extends('layout')
@section('content')
    <div class="container">
        <div id="app">
            <quote :quote='@json($quote)' :company='@json($company)'> </quote>
        </div>
    </div>
@endsection
