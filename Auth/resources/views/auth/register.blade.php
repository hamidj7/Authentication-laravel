@extends('layout.master')
@section('content')
    <div class="col-12 col-md-6">
        <div class="card">
            <h5 class="card-header">Register</h5>
            <div class="card-body">
                @if (session()->has('error'))
                    <div class="alert alert-danger"> {{ session('error') }} </div>
                @endif
                @if (session()->has('success'))
                    <div class="alert alert-success"> {{ session('success') }} </div>
                @endif
                <form action="{{ route('register.post') }}" method="POST">
                    @csrf
                    <div class="mb-t">
                        <label class="form-label">username</label>
                        <input type="text" name="username" class="form-control" value="{{ old('username') }}">
                        <div class="form-text text-danger">
                            @error('username')
                                {{ $message }}
                            @enderror
                        </div>
                    </div>
                    <div class="mb-t">
                        <label class="form-label">Email</label>
                        <input type="text" name="email" class="form-control" value="{{ old('email') }}">
                        <div class="form-text text-danger">
                            @error('email')
                                {{ $message }}
                            @enderror
                        </div>
                    </div>
                    <div class="mb-t">
                        <label class="form-label">password</label>
                        <input type="text" name="password" class="form-control" value="{{ old('password') }}">
                        <div class="form-text text-danger">
                            @error('password')
                                {{ $message }}
                            @enderror
                        </div>
                    </div>
                    <div class="mb-t">
                        <label class="form-label">confirm password</label>
                        <input type="text" name="password_confirmation" class="form-control">
                        <div class="form-text text-danger">
                            @error('password_confirmation')
                                {{ $message }}
                            @enderror
                        </div>
                    </div>
                    <button class="btn btn-primary">Submit</button>
                </form>
            </div>
        </div>
    </div>
@endsection
