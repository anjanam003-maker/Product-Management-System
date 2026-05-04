@extends('layout.form')

@section('title', 'Management System')

@section('content')

<form method="POST" action="/management/update/{{ $manage->id }}">
    @csrf
    @method('PUT')

    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" value="{{ old('name', $manage->name) }}">
    </div>

    <div class="form-group">
        <label>Price</label>
        <input type="number" name="price" value="{{ old('price', $manage->price) }}">
    </div>

    <div class="form-group">
        <label>Description</label>
        <textarea name="description">{{ old('description', $manage->description) }}</textarea>
    </div>

    <button type="submit">Update</button>
</form>

@endsection