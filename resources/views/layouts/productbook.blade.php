<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>
        @yield('title', 'Productbook')
    </title>

    <style>
        body {
            margin: 0;
            background: #f3f4f6;
            color: #1f2937;
            font-family: Arial, sans-serif;
        }

        nav {
            background: #111827;
            padding: 16px 24px;
        }

        nav a {
            color: white;
            margin-right: 18px;
            text-decoration: none;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .card {
            background: white;
            border-radius: 8px;
            padding: 24px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input,
        select,
        textarea {
            width: 100%;
            box-sizing: border-box;
            border: 1px solid #d1d5db;
            border-radius: 5px;
            padding: 10px;
            font-size: 15px;
        }

        textarea {
            min-height: 120px;
        }

        #subcategory-container {
            display: flex;
            flex-direction: column;
            gap: 8px;
            border: 1px solid #d1d5db;
            border-radius: 5px;
            min-height: 48px;
            padding: 12px;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            font-weight: normal;
            margin: 0;
            padding: 8px;
            border-radius: 5px;
        }

        .radio-option:hover {
            background: #f3f4f6;
        }

        .radio-option input[type="radio"] {
            width: auto;
            margin: 0;
        }

        .subcategory-message {
            margin: 0;
            color: #6b7280;
        }

        button,
        .button {
            display: inline-block;
            border: none;
            border-radius: 5px;
            background: #2563eb;
            color: white;
            cursor: pointer;
            padding: 10px 16px;
            text-decoration: none;
        }

        .button-secondary {
            background: #6b7280;
        }

        .button-danger {
            background: #dc2626;
        }

        .error {
            color: #dc2626;
            font-size: 14px;
            margin-top: 5px;
        }

        .alert-success {
            background: #dcfce7;
            border: 1px solid #86efac;
            border-radius: 5px;
            color: #166534;
            margin-bottom: 20px;
            padding: 12px;
        }

        .alert-error {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            border-radius: 5px;
            color: #991b1b;
            margin-bottom: 20px;
            padding: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border-bottom: 1px solid #e5e7eb;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #f9fafb;
        }

        .actions {
            display: flex;
            gap: 6px;
        }

        .actions form {
            margin: 0;
        }
    </style>
</head>

<body>
    <nav>
        <a href="{{ route('products.index') }}">
            Productbook
        </a>

        <a href="{{ route('products.create') }}">
            Add Product
        </a>
    </nav>

    <main class="container">
        @if (session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="alert-error">
                <strong>
                    Please correct the following errors:
                </strong>

                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
