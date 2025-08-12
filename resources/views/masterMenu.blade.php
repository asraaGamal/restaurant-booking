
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
      @foreach($categories as $category)
        <li data-filter=".{{ strtolower($category->name) }}">{{ $category->name }}</li>
      @endforeach
    </ul>

    <div class="filters-content">
      <div class="row grid">
        @foreach($categories as $category)
          @foreach($category->products as $product)
            <div class="col-sm-6 col-lg-4 all {{ strtolower($category->name) }}">
              <div class="box">
                <div>
                  <div class="img-box">
                    <img src="{{ asset('images/' . $product->image) }}" alt="{{ $product->name }}">
                  </div>
                  <div class="detail-box">
                    <h5>{{ $product->name }}</h5>
                    <p>{{ $product->description }}</p>
                    <div class="options">
                      <h6>{{ $product->price }} $</h6>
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
          @endforeach
        @endforeach
      </div>
    </div>
  </div>
</section>
 


  <!-- end food section -->