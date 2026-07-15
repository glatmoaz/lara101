<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Customerbook</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
            line-height: 1.5;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th,
        td {
            border: 1px solid #cccccc;
            padding: 10px;
            text-align: left;
        }

        th {
            background: #eeeeee;
        }

        a,
        button {
            margin-right: 6px;
        }

        .success {
            padding: 12px;
            margin: 15px 0;
            background: #e7f7e7;
            border: 1px solid #8fbe8f;
        }

        .inline-form {
            display: inline;
        }
    </style>
</head>

<body>

    <h1>Customerbook</h1>

    <p>
        <a href="{{ route('customers.create') }}">
            Add New Customer
        </a>
    </p>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    @if ($customers->isEmpty())
        <p>No customer records are available.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Name</th>
                    <th>Gender</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
            <p>
    Current page: {{ $customers->currentPage() }}
</p>

                @foreach ($customers as $customer)
                
                    <tr>
                        <!-- <td>{{ $loop->iteration }}</td> -->
                        <td> {{ $customers->firstItem() + $loop->index }}</td>

                        <td>{{ $customer->name }}</td>
                        
                        <td>{{ $customer->gender?->name ?? 'Not assigned' }}</td>


                        <td>{{ $customer->email }}</td>

                        <td>{{ $customer->phone }}</td>

                        <td>
                            <a
                                href="{{ route(
                                    'customers.show',
                                    $customer
                                ) }}"
                            >
                                View
                            </a>

                            <a
                                href="{{ route(
                                    'customers.edit',
                                    $customer
                                ) }}"
                            >
                                Edit
                            </a>

                            <form
                                class="inline-form"
                                action="{{ route(
                                    'customers.destroy',
                                    $customer
                                ) }}"
                                method="POST"
                                onsubmit="return confirm(
                                    'Delete this customer?'
                                )"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{ $customers->links() }}
    @endif
</body>
</html>
