<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/style1.css">
    <title>Document</title>

</head>

<body>
  <form action="{{ route('store') }}" method="post">
    @csrf
            <h5>Add New Category</h5>
        <div>
            <label>Category Name:</label>
            <input type="text" name="name" required>
        </div>
        <div>
            <label>Quantity:</label>
            <input type="number" name="quantity" required>
        </div>
        <div>
            <label>Price:</label>
            <input type="number" name="price" required>
        </div>
        <div>
            <input type="submit" name="add " value="Add Category">
        </div>
    </form>
</body>

</html>