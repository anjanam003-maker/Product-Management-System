<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <style>
        .form-container{
            width:400px;
            margin:40px auto;
            padding:20px;
            border:1px solid #ddd;
            border-radius:8px;
            background:#f9f9f9;
        }

        .form-container h3{
            text-align:center;
            margin-bottom:20px;
        }

        .form-group{
            margin-bottom:15px;
        }

        .form-group label{
            display:block;
            margin-bottom:5px;
        }

        .form-group input,
        .form-group textarea{
            width:100%;
            padding:8px;
            border:1px solid #ccc;
            border-radius:4px;
        }

        button{
            width:100%;
            padding:10px;
            background:#007bff;
            color:white;
            border:none;
            border-radius:5px;
            cursor:pointer;
        }
        @yield('style')
    </style>

</head>
<body>
    <h1>Product Management</h1>

    @yield('content')

    <p>Footer Section</p></style>
    
</body>
</html>
