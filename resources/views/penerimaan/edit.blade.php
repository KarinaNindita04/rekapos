@extends('layouts.app')

@section('content')

<div style="padding:20px;background:white;border-radius:12px;max-width:500px;">

    <h3>Edit Penerimaan</h3>

    <form method="POST" action="{{ url('/penerimaan/'.$data->id.'/update') }}">
        @csrf

        <label>Tanggal</label>
        <input type="date" name="tanggal" value="{{ $data->tanggal }}" class="form-control">

        <br>

        <label>Sumber</label>
        <input type="text" name="sumber" value="{{ $data->sumber }}" class="form-control">

        <br>

        <label>Kategori</label>
        <input type="text" name="kategori" value="{{ $data->kategori }}" class="form-control">

        <br>

        <label>Nominal</label>
        <input type="number" name="nominal" value="{{ $data->nominal }}" class="form-control">

        <br>

        <button class="btn btn-success">Update</button>
    </form>

</div>

@endsection