@extends('layout.form')

@section('title', 'Management System')

@section('content')
    <form method="POST" action="/management/save">
        @csrf
        
        @if ($errors->all())
            <ul>
                @foreach ($errors->all() as $error)
                    <li style="color:red">{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" >
        </div>

        <div class="form-group">
            <label>Price</label>
            <input type="number" name="price" >
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea name="description"></textarea>
        </div>
        <button value="submit">Save</button>
    </form>
@endsection