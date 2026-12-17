@extends('layout.master')
@section('content')
    <div class="col-12 col-md-10">
        <div class="card">
            <div class="card-body text-center">
                <h2 class="mb-4">
                    Authentication
                </h2>
                @if (auth()->check())
                <h1 class="fw-light">
                    {{auth()->user()->name}}
                </h1>
                @endif
                <p class="fw-bold lh-lg">
                    Greetings and greetings, this is my first project in the Laravel framework on the topic of
                    authentication. It includes sections for login, registration, forgotten password, and password recovery
                    by sending an email.
                    And it has been implemented using a MySQL database.
                </p>
            </div>
        </div>
    </div>
@endsection
