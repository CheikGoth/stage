@extends('layouts.dash')

@section('content')
<div class="container">
    <h1>Import</h1>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('import.post') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="file" id="file" class="form-control" required>
        <input type="submit" value="Import" class="btn btn-primary mt-2">
    </form>
</div>
@endsection
