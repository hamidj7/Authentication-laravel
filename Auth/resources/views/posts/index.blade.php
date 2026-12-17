@extends('layout.master')
@section('content')
@foreach ($posts as $post)
    
    <div class="col-12 col-md-10">
        <div class="card mb-3">
            <div class="card-body">
                <div class="card-title fs-5 fw-bolder"> {{$post->title}} </div>
                <div class="card-text"> {{$post->description}} </div>
            </div>
        </div>
    </div>
@endforeach
@endsection