@extends('layouts.app')

@section('content')

@php
    $user = $user ?? auth()->user();
@endphp

<div style="max-width:500px;background:white;padding:20px;border-radius:12px;">

    <h2>Edit Profile</h2>

    @if(session('success'))
        <p style="color:green">{{ session('success') }}</p>
    @endif

    @if(!$user)
        <p style="color:red">User belum login</p>
    @else

    <form method="POST" action="/profile" enctype="multipart/form-data">
        @csrf

        <label>Nama</label>
        <input type="text" name="name" value="{{ $user->name }}" class="form-control">

        <br>

        <label>NIP</label>
        <input type="text" name="nip" value="{{ $user->nip }}" class="form-control">

        <br>

        <label>Foto</label>
        <input type="file" name="photo" class="form-control">

        <br>

        @if($user->photo)
            <img src="{{ asset('uploads/'.$user->photo) }}"
                 style="width:80px;height:80px;border-radius:50%;object-fit:cover;">
        @endif

        <br><br>

        <button class="btn btn-primary">Simpan</button>

    </form>

    @endif

</div>

@endsection