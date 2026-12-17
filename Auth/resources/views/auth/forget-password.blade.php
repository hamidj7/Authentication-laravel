@extends('layout.master')
@section('content')
    <div class="col-12 col-md-10">
        <div class="card">
            <div class="card-header">Forget Password</div>
            <div class="card-body">
                @if (session()->has('error'))
                    <div class="form-text text-danger">
                        {{ session('error') }}
                    </div>
                @endif
                @if (session()->has('success'))
                    <div class="form-text text-danger">
                        {{ session('success') }}
                    </div>
                @endif
                <form action="{{ route('forget.password.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="text" name="email" class="form-control">
                        <div class="form-text text-danger">
                            @error('email')
                                {{ $message }}
                            @enderror
                        </div>
                    </div>
                    <button class="btn btn-primary" type="submit">Submit</button>
                </form>
            </div>
        </div>
    </div>
@endsection
