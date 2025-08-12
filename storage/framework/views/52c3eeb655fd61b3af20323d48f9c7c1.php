<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>
<div class="container">
  <h2>Users Table</h2>
 
  <table class="table">
    <thead>
      <tr>
          <th>Id</th>
        <th>User Name</th>
        <th>Email</th>
        <th>Update</th>
        <th>Delete</th>
      </tr>
    </thead>
    <tbody>
    <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
    <tr>
               <td><?php echo e($user->id); ?></td>
              <td><?php echo e($user->user_name); ?></td>
              <td><?php echo e($user->user_email); ?></td>
              <td><a href="posts/<?php echo e($user->id); ?>/edit">update</a></td>
        <td>
           <form action="posts/<?php echo e($user->id); ?>" method="POST" >
           <?php echo csrf_field(); ?>
           <?php echo method_field('DELETE'); ?>
         <button type="submit" class="btn btn-default">Delete</button>
         </form>
        </td>
           </tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </tbody>
  </table>
</div>
</body>
</html>
<?php /**PATH D:\xampp2\htdocs\fayoum\resources\views/all_users.blade.php ENDPATH**/ ?>