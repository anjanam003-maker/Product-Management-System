<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <style>
        /*.header{
            background: #9ca0da;
            border-bottom: 1px solid #e8e8e8;
            padding: 0 2rem;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .header h2{
            color: white;
        }*/
        
        .form-wrapper {
            min-height: 80vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f4f7fb;
        }

        .form-card {
            width: 420px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .form-card h2 {
            text-align: center;
            margin-bottom: 25px;
            color: #c8ced4;
        }

        .form-group {
            margin-bottom: 16px;
        }

        .form-group label {
            display: block;
            margin-bottom: 6px;
            font-weight: bold;
            color: #fdf7f7;
        }

        .form-group input {
            width: 100%;
            height: 42px;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            font-size: 15px;
            box-sizing: border-box;
        }

        .form-group input:focus {
            outline: none;
            border-color: #1f6feb;
        }

        
        
        /*button {
            width: 100%;
            height: 44px;
            background: #05152c;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #061c3f;
        }

        .error-box {
            background: #ffecec;
            color: red;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .error-box ul {
            margin: 0;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .page-header h2 {
            font-size: 1.1rem;
            font-weight: 600;
            color: #111;
        }

        .btn-add {
            padding: 8px 16px;
            font-size: 13px;
            border: 1px solid #bbb;
            border-radius: 6px;
            background: #fff;
            cursor: pointer;
            text-decoration: none;
            color: #111;
        }

        .btn-add:hover { background: #f5f5f5; }

        .table-card {
            background: #fff;
            border: 1px solid #e5e5e5;
            border-radius: 10px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        thead tr {
            border-bottom: 1px solid #e5e5e5;
            background: #fafafa;
        }

        thead th {
            text-align: left;
            padding: 11px 16px;
            font-size: 11px;
            font-weight: 600;
            color: #888;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        tbody tr {
            border-bottom: 1px solid #f0f0f0;
            transition: background 0.1s;
        }

        tbody tr:last-child { border-bottom: none; }
        tbody tr:hover { background: #fafafa; }

        tbody td {
            padding: 13px 16px;
            color: #111;
            vertical-align: middle;
        }

        .td-desc {
            color: #888;
            font-size: 13px;
            max-width: 240px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .td-price { font-weight: 600; }

        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .btn-edit {
            padding: 5px 12px;
            font-size: 12px;
            border: 1px solid #ddd;
            border-radius: 6px;
            background: #fff;
            color: #111;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-edit:hover { background: #f5f5f5; }

        .btn-delete {
            padding: 5px 12px;
            font-size: 12px;
            border: 1px solid #fca5a5;
            border-radius: 6px;
            background: #fff;
            color: #dc2626;
            cursor: pointer;
        }

        .btn-delete:hover { 
            background: #fef2f2; 
        }*/
        /* Remove or replace old global button style */
    button {
        border: none;
        border-radius: 6px;
        cursor: pointer;
    }

    /* Page spacing */
    #content, .content-wrapper {
        padding: 25px;
    }

    /* Header */
    .header {
        background: #9ca0da;
        padding: 0 2rem;
        height: 70px;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .header h3 {
        margin: 0;
        font-weight: 700;
    }

    .header a {
        color: #111;
        font-weight: 500;
    }

    /* Add button */
    .btn-add-product {
        width: auto !important;
        height: 44px;
        padding: 0 22px;
        border-radius: 6px;
        background: #0d6efd;
        color: white;
    }

    /* Table */
    .table th,
    .table td {
        vertical-align: middle;
        padding: 14px 12px;
    }

    .table th:last-child,
    .table td:last-child {
        width: 180px;
        text-align: center;
    }

    /* Action buttons */
    .action-buttons {
        display: flex;
        gap: 8px;
        justify-content: center;
    }

    .btn-action {
        width: 75px !important;
        height: 36px;
        font-size: 14px;
        border-radius: 6px;
    }

    .btn-edit {
        background: #0d6efd;
        color: white;
    }

    .btn-delete {
        background: #05152c;
        color: white;
    }
    .auth-header {
        justify-content: center;
    }

    .logout-btn {
        background: transparent;
        color: #111;
        font-weight: 500;
        width: auto !important;
        height: auto !important;
        padding: 0;
    }

    .logout-btn:hover {
        text-decoration: underline;
        background: transparent;
    }
    </style>
    
</head>
<body>

    
    <div class="header {{ request()->is('register') || request()->is('login') ? 'auth-header' : '' }}">
        <h3>Product Management</h3>

        @if (session()->has('users'))
            <div class="nav-links">
                <a href="/category">Category</a>
                <a href="/products">Home</a>

                <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        @endif
    </div>
    <div>

        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous"></script>
</body>
</html>