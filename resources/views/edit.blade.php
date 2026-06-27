<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style1.css') }}">
    <title>Document</title>

</head>

<body>

    @if (session('success'))
        <div class="g2">
            {{ session('success') }}
        </div>

        <script>
            setTimeout(function() {
                window.location.href = "{{ route('index') }}";
            }, 2000); // 2 seconds baad index page
        </script>
    @endif

    <form action="{{ route('update', $medicines->id) }}" method="post">
        @csrf
        <h5>Edit Category</h5>
        <div>
            <label>Category Name:</label>
            <input type="text" name="name" value="{{ $medicines->name }}">
        </div>
        <div>
            <label>Quantity:</label>
            <input type="number" name="quantity" value="{{ $medicines->quantity }}">
        </div>
        <div>
            <label>Price:</label>
            <input type="number" name="price" value="{{ $medicines->price }}">
        </div>
        <div>
            <input type="submit" name="" value="Update Category">
        </div>
    </form>

</body>

</html>
