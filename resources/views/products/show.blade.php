@extends('layouts.master')

@section('title', 'Détails produit')

@section('content')
<h2>{{ $product['title'] }}</h2>

<img src="{{ asset('images/' . $product['image']) }}" width="200">

<p>{{ $product['description'] }}</p>
<p><strong>Prix:</strong> {{ $product['price'] }} MAD</p>

<a href="/products">← Retour</a>
@endsection
