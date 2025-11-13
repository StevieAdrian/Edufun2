@extends('layout.master')

@section('content')

    <strong>
        <h5>Popular</h5>
    </strong>

    @foreach ($articles as $i)
        <div class="card mb-3" style="max-width: 540px;">
            <div class="row g-0">
                <div class="col-md-4">
                    <img src="https://picsum.photos/id/{{ $i->id }}/400/400" class="img-fluid rounded-start" alt="...">
                </div>
                <div class="col-md-8">
                    <div class="card-body">
                        <h5 class="card-title">{{$i->title}}</h5>
                        <p class="card-text">{{$i->publish_date}}</p>
                        <p class="card-text"> {{Str::limit($i->short_description, 10)}}</p>
                        <a href="{{ route('article.details', $i->id) }}" class="btn btn-primary">read more...</a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    <div class="column">
        <span>Page</span>
        <span>|</span>
        @for ($i = 1; $i <= $totalPage; $i++)
            {{-- <span>{{ $i }}</span> --}}
            <a href="{{ route('popular', $i) }}"> {{ $i }} </a>
        @endfor
    </div>

@endsection
