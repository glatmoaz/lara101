<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>@yield('title', 'Laravel Guestbook')</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 900px;
            margin: 30px auto;
            padding: 0 20px;
            line-height: 1.6;
        }

        nav {
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #dddddd;
        }

        nav a {
            margin-right: 15px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 10px;
            border: 1px solid #cccccc;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #f3f3f3;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            margin-top: 5px;
        }

        textarea {
            min-height: 150px;
        }

        button {
            margin-top: 15px;
            padding: 10px 18px;
            cursor: pointer;
        }

        .success {
            margin-bottom: 20px;
            padding: 12px;
            background: #e8f7e8;
            border: 1px solid #9ac99a;
        }

        .errors {
            margin-bottom: 20px;
            padding: 12px;
            background: #fdeaea;
            border: 1px solid #d99b9b;
        }
    </style>
</head>

<body>

    <nav>
        <a href="{{ route('guestbook.index') }}">
            Guestbook
        </a>

        <a href="{{ route('guestbook.create') }}">
            Add Message
        </a>
    </nav>

    @yield('content')

</body>
</html>
