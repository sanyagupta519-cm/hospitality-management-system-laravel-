<h1>Add Room</h1>
<form action="{{ route('rooms.store') }}" method="POST">
    @csrf
    Room Number: <input type="text" name="room_number"><br>
    Type: <input type="text" name="type"><br>
    Price: <input type="number" step="0.01" name="price"><br>
    <button type="submit">Save</button>
</form>
