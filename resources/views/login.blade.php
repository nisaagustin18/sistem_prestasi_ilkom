@extends('layout')

@section('content')
    <form method="POST" action="{{ route('login') }}" class="card p-4 mx-auto" style="max-width: 380px">
        @csrf
        <h1 class="h4 mb-3">Masuk</h1>
        @error('email')
            <div class="alert alert-danger">{{ $message }}</div>
        @enderror
        <label class="form-label" for="email">Email</label>
        <input class="form-control mb-3" type="email" id="email" name="email" value="{{ old('email') }}" required>
        <label class="form-label" for="password">Password</label>
        <input class="form-control mb-3" type="password" id="password" name="password" required>
        <button class="btn btn-primary">Masuk</button>
    </form>
@endsection