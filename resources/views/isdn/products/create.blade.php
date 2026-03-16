@extends('layouts.isdn')

@section('content')
    <h1 class="h4 mb-3">Add Product</h1>

    <div class="card">
        <div class="card-body">
            <form method="POST" action="{{ route('products.store') }}">
                @include('isdn.products.form', ['submitLabel' => 'Create'])
            </form>
        </div>
    </div>
@endsection

