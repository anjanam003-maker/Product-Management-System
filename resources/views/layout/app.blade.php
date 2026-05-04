<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f0f2f5;
            padding: 20px;
        }

        .container {
            margin: 0 auto;
            padding: 30px;
            border-radius: 10px;

        }

        label {
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            font-weight: bold;
            color: #000000;
        }

        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 9px 12px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 14px;
            box-sizing: border-box;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            padding: 12px 15px;
            text-align: left;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        tbody tr {
            border-bottom: 1px solid #e0e0e0;
            transition: background 0.2s;
        }

        
        tbody td {
            padding: 12px 15px;
            font-size: 14px;
            color: #333;
        }
        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
         .search-box{
            display: flex;
            gap: 10px;
            align-items: center;
            border: 1px solid #ccc;
            padding: 10px;
            width: fit-content;
            background: #f9f9f9;
        }

        .search-box input{
            padding: 8px;
        }

        .search-box select{
            padding: 8px;
        }

        .search-box button{
            padding: 8px 12px;
        }

        @yield('styles')  
    </style>
</head>
<body>
    <h1>Product Management</h1>

    @yield('content')

    <p>Footer Section</p></style>
    
</body>
</html>
