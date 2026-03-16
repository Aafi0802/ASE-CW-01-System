@extends('layouts.isdn')

@section('content')
    <h1 class="h4 mb-3">Edit Product</h1>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('products.update', $product) }}">
                @method('PUT')
                @include('isdn.products.form', ['submitLabel' => 'Save'])
            </form>
        </div>
    </div>
@endsection

