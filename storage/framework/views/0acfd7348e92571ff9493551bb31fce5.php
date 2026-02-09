<!DOCTYPE html>
<html>
<head>
    <title>Laravel 12 Pagination Using jQuery AJAX Step-by-Step Guide</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <h5 class="card-header bg-primary text-white">Laravel 12 Pagination Using jQuery AJAX Step-by-Step Guide - ItStuffSolutiotions</h5>
            <div class="card-body ">
                <div class="table_data">
                  <?php echo $__env->make('pagination', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
               </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.4/jquery.min.js"></script>

    <script>

        
    </script>
  
  <script>
    $(document).ready(function(){

    $(document).on('click', '.pagination a', function(event){
        event.preventDefault(); 
        var page = $(this).attr('href').split('page=')[1];
        get_data(page);
    });

    function get_data(page)
    {
        $.ajax({
            url:"<?php echo e(route('ajax.pagination')); ?>?page="+page,
            success:function(data)
            {
                $('.table_data').html(data);
            }
       });
    }
    
    });
</script>
   
</body>

</html>
<?php /**PATH C:\xampp\htdocs\laravel-yajra-datable\resources\views/list.blade.php ENDPATH**/ ?>