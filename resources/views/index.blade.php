
@extends('layout.app')

@section('title', 'Management System')

@section('content')

<div class="container">
    <div class="top-bar">
        <a href="/management/add" class="btn-add">Add</a>
    </div>

    <form method="GET" action="/management">
        <div class="search-box">
            <input type="text" name="search" placeholder="Search here" value="{{ $search ?? '' }}">
            <button type="submit">Search</button>
        </div>
    </form>
    @if (session('success'))
        <span>{{ session('success') }}</span>
    @endif

    @if (session('error'))
        <span>{{ session('error') }}</span>
    @endif

    <table>
        <thead>
            <tr>
                <th>Name</th>
                <th>Price</th>
                <th>Description</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($manage as $management)

            <tr>
                <td>{{ $management->name }}</td>
                <td>{{ $management->price }}</td>
                <td>{{ $management->description }}</td>

                <td>
                    <a href="/management/{{$management->id}}/edit"><button value="submit">Edit</button></a>

                    <form action="/management/{{ $management->id }}/delete" method="POST" onsubmit="return confirm('Are you sure')" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>

            </tr>

            @endforeach
        </tbody>
    </table>
</div>

@endsection
