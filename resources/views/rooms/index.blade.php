<h1>Rooms</h1>
<a href="{{ route('rooms.create') }}">Add Room</a>
<table border="1">
<tr><th>Room Number</th><th>Type</th><th>Price</th><th>Status</th></tr>
@foreach($rooms as $room)
<tr>
<td>{{ $room->room_number }}</td>
<td>{{ $room->type }}</td>
<td>{{ $room->price }}</td>
<td>{{ $room->is_available ? 'Available':'Booked' }}</td>
</tr>
@endforeach
</table>
