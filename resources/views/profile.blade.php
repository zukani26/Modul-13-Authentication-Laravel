@extends('layouts.app')

@section('content')
    <div class="container my-5">
        <h3>My Profile</h3>

        <div class="card p-4">
            <p><strong>Nama:</strong> {{ $user->name }}</p>
            <p><strong>Email:</strong> {{ $user->email }}</p>
        </div>
    </div>
    @include('default')
@endsection
