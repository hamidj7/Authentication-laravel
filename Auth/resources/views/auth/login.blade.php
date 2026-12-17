@extends('layout.master')
@section('content')
    <div class="col-12 col-md-6">
        <div class="card">
            <div class="card-header">Login</div>
            <div class="card-body">
                @if (session()->has('error'))
                    <div class="alert alert-danger"> {{ session('error') }} </div>
                @endif
                @if (session()->has('success'))
                    <div class="alert alert-success"> {{ session('success') }} </div>
                @endif
                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="text" name="email" class="form-control" value="{{ old('email') }}">
                        <div class="form-text text-danger">
                            @error('email')
                                {{ $message }}
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="text" name="password" class="form-control" value="{{ old('password') }}">
                        <div class="form-text text-danger">
                            @error('password')
                                {{ $message }}
                            @enderror
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary">submit</button>
                </form>
                <a href="{{route('forget.password')}}" class="mt-3">Forget Password</a>
            </div>
        </div>
    </div>
@endsection
