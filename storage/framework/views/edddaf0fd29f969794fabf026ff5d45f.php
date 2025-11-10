<h1>Rooms</h1>
<a href="<?php echo e(route('rooms.create')); ?>">Add Room</a>
<table border="1">
<tr><th>Room Number</th><th>Type</th><th>Price</th><th>Status</th></tr>
<?php $__currentLoopData = $rooms; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $room): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
<tr>
<td><?php echo e($room->room_number); ?></td>
<td><?php echo e($room->type); ?></td>
<td><?php echo e($room->price); ?></td>
<td><?php echo e($room->is_available ? 'Available':'Booked'); ?></td>
</tr>
<?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</table>
<?php /**PATH C:\Users\Sanya\HotelMini\resources\views/rooms/index.blade.php ENDPATH**/ ?>