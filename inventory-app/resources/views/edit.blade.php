<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Item</title>
</head>
<body>
        <h1>Edit Inventory Item</h1>
        <form action="/inventory/{{ $item->id }}" method="POST">
            @csrf
            @method('PUT')
            <input type="text" name="item" value="{{ $item->name }}" required>
            <button type="submit">Update</button>
        </form>
        <p><a href="/inventory">back to inventory</a></p>
</body>
</html>