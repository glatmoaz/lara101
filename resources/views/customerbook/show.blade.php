<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Customer Details</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 700px;
            margin: 30px auto;
            padding: 0 20px;
            line-height: 1.6;
        }

        .success {
            padding: 12px;
            margin-bottom: 15px;
            background: #e7f7e7;
            border: 1px solid #8fbe8f;
        }

        .customer-details {
            padding: 20px;
            border: 1px solid #cccccc;
            background: #f7f7f7;
        }

        form {
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <h1>Customer Details</h1>

    @if (session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <div class="customer-details">
        <p>
            <strong>ID:</strong>
            {{ $customer->id }}
        </p>

        <p>
            <strong>Name:</strong>
            {{ $customer->name }}
        </p>

        <p>
            <strong>Gender:</strong>
        {{ $customer->gender?->name ?? 'Not assigned' }}
       </p>


        <p>
            <strong>Email:</strong>
            {{ $customer->email }}
        </p>

        <p>
            <strong>Phone:</strong>
            {{ $customer->phone }}
        </p>

        <p>
            <strong>Created:</strong>
            {{ $customer->created_at->format(
                'd M Y, h:i A'
            ) }}
        </p>

        <p>
            <strong>Updated:</strong>
            {{ $customer->updated_at->format(
                'd M Y, h:i A'
            ) }}
        </p>
    </div>

    <p>
        <a href="{{ route('customers.edit', $customer) }}">
            Edit Customer
        </a>
    </p>

    <form
        action="{{ route('customers.destroy', $customer) }}"
        method="POST"
        onsubmit="return confirm('Delete this customer?')"
    >
        @csrf
        @method('DELETE')

        <button type="submit">
            Delete Customer
        </button>
    </form>

    <p>
        <a href="{{ route('customers.index') }}">
            Return to Customer List
        </a>
    </p>

</body>
</html>
