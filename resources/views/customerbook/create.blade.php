<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>Add Customer</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 700px;
            margin: 30px auto;
            padding: 0 20px;
            line-height: 1.5;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        input {
            width: 100%;
            box-sizing: border-box;
            padding: 10px;
            margin-top: 5px;
        }

        button {
            margin-top: 20px;
            padding: 10px 18px;
        }

        .errors {
            padding: 12px;
            background: #fbe7e7;
            border: 1px solid #cf9292;
        }

        input,
select {
    width: 100%;
    box-sizing: border-box;
    padding: 10px;
    margin-top: 5px;
}

    </style>
</head>

<body>

    <h1>Add Customer</h1>

    @if ($errors->any())
        <div class="errors">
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

    <form
    action="{{ route('customers.store') }}"
    method="POST"
>
    @csrf

    <label for="name">
        Customer Name
    </label>

    <input
        type="text"
        id="name"
        name="name"
        value="{{ old('name') }}"
    >

    @error('name')
        <div class="field-error">
            {{ $message }}
        </div>
    @enderror

    <label for="gender_id">
        Gender
    </label>

    <select
        id="gender_id"
        name="gender_id"
    >
        <option value="">
            Select gender
        </option>

        @foreach ($genders as $gender)
            <option
                value="{{ $gender->id }}"
                @selected(
                    old('gender_id') == $gender->id
                )
            >
                {{ $gender->name }}
            </option>
        @endforeach
    </select>

    @error('gender_id')
        <div class="field-error">
            {{ $message }}
        </div>
    @enderror

    <label for="email">
        Email Address
    </label>

    <input
        type="email"
        id="email"
        name="email"
        value="{{ old('email') }}"
    >

    @error('email')
        <div class="field-error">
            {{ $message }}
        </div>
    @enderror

    <label for="phone">
        Phone Number
    </label>

    <input
        type="text"
        id="phone"
        name="phone"
        value="{{ old('phone') }}"
    >

    @error('phone')
        <div class="field-error">
            {{ $message }}
        </div>
    @enderror

    <button type="submit">
        Save Customer
    </button>
</form>


    <p>
        <a href="{{ route('customers.index') }}">
            Return to Customer List
        </a>
    </p>

</body>
</html>
