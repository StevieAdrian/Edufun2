@extends('layout.master')

@section('content')

<div class="container mt-4">
    <div class="row">
        @foreach ($writers as $i)
            <div class="col-sm-6 col-md-4 col-lg-3 mb-4">
                <div class="card h-100" style="width: 18rem;">
                    <a href="#" class="text-decoration-none text-dark">
                        <img src="{{ asset('assets/writers/' . $i->photo) }}" class="card-img-top" alt="{{ $i->name }}">
                        <div class="card-body">
                            <h5 class="card-title">{{ $i->name }}</h5>
                            <p class="card-text">{{ $i->specialty }}</p>
                        </div>
                    </a>
                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection
