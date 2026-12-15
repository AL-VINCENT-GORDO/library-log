<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Library Log')</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1100px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        nav {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid #ccc;
            flex-wrap: wrap;
        }

        nav a {
            text-decoration: none;
            font-weight: bold;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 1rem;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 0.6rem;
            text-align: left;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            margin-bottom: 0.25rem;
            font-weight: bold;
        }

        input {
            width: 100%;
            max-width: 420px;
            padding: 0.45rem;
            box-sizing: border-box;
        }

        button {
            cursor: pointer;
            padding: 0.4rem 0.7rem;
        }

        .alert-success {
            background: #e6f7ed;
            border: 1px solid #2e7d32;
            color: #166534;
            padding: 0.75rem;
            margin-bottom: 1rem;
        }

        .alert-error {
            background: #fdecea;
            border: 1px solid #c62828;
            color: #991b1b;
            padding: 0.75rem;
            margin-bottom: 1rem;
        }
    </style>
</head>

<body>

    <nav>
        <a href="{{ route('books.index') }}">Books List</a>
        <a href="{{ route('books.create') }}">Add Book</a>
        <a href="{{ route('borrowings.create') }}">Borrow a Book</a>
        <a href="{{ route('borrowings.index') }}">Borrowing Log</a>
    </nav>

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="alert-error">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert-error">
            <strong>Please correct the following errors:</strong>

            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

</body>
</html>
