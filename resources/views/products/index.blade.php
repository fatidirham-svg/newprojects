@extends ('layouts.master')
@section ('title', 'Product')
@section ('content')
<h2>Nos Products</h2>
<div class="row">@foreach ($products as $product)
    <x-product-card :product="$product" />
@endforeach </div>
 
@endsection