@extends('layout.app')

@section('title' )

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

            <form method="POST" action="/register" onsubmit="return checkPassword()">
                @csrf

                <div class="form-group">
                    <label style="color:black">Name</label>
                    <input type="text" name="name" placeholder="Enter your name">
                </div>

                <div class="form-group">
                    <label style="color:black">Phone No.</label>
                    <input type="text" name="phone" placeholder="Enter phone number">
                </div>

                <div class="form-group">
                    <label style="color:black">Email</label>
                    <input type="email" name="email" placeholder="Enter email address">
                </div>

                <div class="form-group">
                    <label style="color:black">Password</label>
                    <input type="password" id="password" name="password" placeholder="Enter password">
                </div>

                <div class="form-group">
                    <label style="color:black">Confirm Password</label>
                    <input type="password" id="confirm_password" name="password_confirmation" placeholder="Confirm password">
                </div>

                <p id="message"></p>

                <button type="submit">Register</button>
                <p>Already have an account?<a href="/login">Login</a></p>
            </form>
        </div>
    </div>
@endsection
    <script>
        function checkPassword() {
            let password = document.getElementById("password").value;
            let confirmPassword = document.getElementById("confirm_password").value;
            let message = document.getElementById("message");

            if (password !== confirmPassword) {
                message.innerHTML = "Passwords do not match";
                message.style.color = "red";
                return false; // stops form submit
            }

            message.innerHTML = "Passwords matched";                
            message.style.color = "green";
            return true; // allows form submit
        }
    </script>
