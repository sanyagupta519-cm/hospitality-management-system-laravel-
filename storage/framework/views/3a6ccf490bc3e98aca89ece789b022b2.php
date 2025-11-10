<h1>Add Room</h1>
<form action="<?php echo e(route('rooms.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    Room Number: <input type="text" name="room_number"><br>
    Type: <input type="text" name="type"><br>
    Price: <input type="number" step="0.01" name="price"><br>
    <button type="submit">Save</button>
</form>
<?php /**PATH C:\Users\Sanya\HotelMini\resources\views/rooms/create.blade.php ENDPATH**/ ?>