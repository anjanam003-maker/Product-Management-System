@extends('layout.app')
@section('title','login' )

@section('content')
    <div class="form-wrapper">
        <div class="form-card">
            <h2>User Registration</h2>

            @if ($errors->any())
                <div class="error-box">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <form method="POST" action="/login">
                @csrf
                <div class="form-group">
                    <label style="color:black">Email</label>
                    <input type="email" name="email" placeholder="Enter email address">
                </div>

                <div class="form-group">
                    <label style="color:black">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter password">
                </div>

                <button type="submit">LogIn</button>
            </form>
            <p>Don't have an account?<a href="/register">Sign up</a></p>
        </div>
    </div>
@endsection