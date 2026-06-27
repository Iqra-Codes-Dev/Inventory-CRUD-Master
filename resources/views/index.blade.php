<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="css/style.css">
    <title>Category List</title>
</head>

<body>
    @if (session('success'))
        <div class="g3">
            {{ session('success') }}
        </div>
    @endif


    <div class="container">

        <div class="header">
            <form action="{{ route('index') }}" method="GET">
                <input type="text" name="search" placeholder="Search Category" value="{{ request('search') }}" />
                <button type="submit">Search</button>
            </form>

            <a href="{{ route('create') }}" class="add-new">+ Add New Category</a>


        </div>
    </div>

    </div>
    <table border="1">
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Quantity</th>
                <th>price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        </tbody>
        @foreach ($medicines as $m)
            <tr>
                <td>{{ $m->id }}</td>
                <td>{{ $m->name }}</td>
                <td>{{ $m->quantity }}</td>
                <td>{{ $m->price }}</td>
                <td>
                    <a href="{{ route('edit', $m->id) }}" class="btn-edit">Edit</a>

                    <form action="{{ route('delete', $m->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-delete"
                            onclick="return confirm('Are you sure you want to delete?')">
                            Delete
                        </button>
                    </form>
                </td>

            </tr>
        @endforeach

    </table>
    @if (request()->has('search') && request('search') != '' && $medicines->count() == 0)
        <div class="g1">
            No category found for "{{ request('search') }}"
    @endif

</body>

</html>
