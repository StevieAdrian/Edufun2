@extends('layout.master')

@section('content')

<div class="card mb-3">
    <h5 class="card-title">{{$article->title}}</h5>
    <img src="https://picsum.photos/id/{{ $article->id }}/200/200" style="height:250px; object-fit:contain;" class="card-img-top" alt="...">
    <div class="card-body">
        <p class="card-text">{{ $article->publish_date }} | by: {{ $article->writer->name}}</p>
      <p class="card-text">{{ $article->description }}</p>
      <p class="card-text"><small class="text-muted">Last updated 3 mins ago</small></p>
    </div>
  </div>

@endsection
