@extends('backend.layouts.app')

@section('main')
<main class="app-main">
    <div class="app-content">
        <div class="container-fluid py-3">
            <p><a href="{{ route('products.index') }}">Back to products</a></p>

            <div class="row g-3">
                @if ($product->product_featured_photo)
                    <div class="col-md-5">
                        <img
                            src="{{ asset($product->product_featured_photo) }}"
                            alt="{{ $product->name }}"
                            class="img-fluid"
                        >
                    </div>
                @endif

                <div class="col">
                    <h1>{{ $product->name }}</h1>
                    <p>{{ $product->description }}</p>

                    <dl>
                        <dt>Price</dt>
                        <dd>{{ $product->price }}</dd>
                        <dt>Quantity</dt>
                        <dd>{{ $product->quantity }}</dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
</main>
@endsection
