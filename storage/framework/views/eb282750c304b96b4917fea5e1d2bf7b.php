
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    
    <script>
    var $grid = $('.grid').isotope({
    itemSelector: '.all',
    layoutMode: 'fitRows'
   });

  $('.filters_menu li').on('click', function () {
    var filterValue = $(this).attr('data-filter');
    $grid.isotope({ filter: filterValue });
  });
</script>
</head>
<body>
    
</body>
</html>
<!-- food section -->

<section class="food_section layout_padding">
  <div class="container">
    <ul class="filters_menu">
      <li class="active" data-filter="*">All</li>
      <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <li data-filter=".<?php echo e(strtolower($category->name)); ?>"><?php echo e($category->name); ?></li>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>

    <div class="filters-content">
      <div class="row grid">
        <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <?php $__currentLoopData = $category->products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-sm-6 col-lg-4 all <?php echo e(strtolower($category->name)); ?>">
              <div class="box">
                <div>
                  <div class="img-box">
                    <img src="<?php echo e(asset('images/' . $product->image)); ?>" alt="<?php echo e($product->name); ?>">
                  </div>
                  <div class="detail-box">
                    <h5><?php echo e($product->name); ?></h5>
                    <p><?php echo e($product->description); ?></p>
                    <div class="options">
                      <h6><?php echo e($product->price); ?> $</h6>
                      <a href="#">

                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="white" class="bi bi-cart" viewBox="0 0 16 16">
                          <path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L1.01 2H.5a.5.5 0 0 1-.5-.5zM4.415 4l1.25 6h7.17l1.25-6H4.415z"/>
                          <path d="M6 13a1 1 0 1 0 0 2 1 1 0 0 0 0-2zm7 1a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                        </svg>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </div>
  </div>
</section>
 


  <!-- end food section --><?php /**PATH D:\xampp2\htdocs\fayoum\resources\views/masterMenu.blade.php ENDPATH**/ ?>