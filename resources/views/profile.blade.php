@extends('layouts.app')

@section('content')
<div class="container-sm my-5">
    <div class="row justify-content-center">
        <div class="p-5 bg-light rounded-3 border col-md-8 col-lg-5 text-center">
            <i class="bi-person-circle fs-1"></i>
            <h4 class="mt-2">My Profile</h4>
            <hr>
            <p class="mb-1 text-muted">Nama</p>
            <h5>{{ $user->name }}</h5>
            <p class="mb-1 mt-3 text-muted">Email</p>
            <h5>{{ $user->email }}</h5>
        </div>
    </div>
</div>
@endsection