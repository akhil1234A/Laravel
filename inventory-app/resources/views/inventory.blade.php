<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Page</title>
</head>

<body>
    <h1>Inventory List</h1>
    <form action="/inventory" method="post">
        @csrf
        <input type="text" name="item" placeholder="Enter the item name" required>
        <button type="submit">Add Item</button>
    </form>

    <ul>
        @foreach ($items as $item)
            <li>{{ $item->name }}
            <a href="/inventory/{{ $item->id }}/edit">Edit</a>
                <form action="/inventory/{{ $item->id }}" method="POST" style="display:inlne;">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Delete</button>
                </form>
            </li>
        @endforeach
    </ul>
</body>

</html>