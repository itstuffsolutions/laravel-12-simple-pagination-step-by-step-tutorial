<!DOCTYPE html>
<html>
<head>
    <title>Laravel 12 Import Very Large CSV into Database With Seeder</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="card">
            <h5 class="card-header">Laravel 12 Import Very Large CSV into Database With Seeder - ItStuffSolutiotions</h5>
            <div class="card-body">
                 <!-- Success/Error Messages -->
            <?php if(session('success')): ?>
                <div class="alert alert-success"><?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="alert alert-danger"><?php echo e(session('error')); ?></div>
            <?php endif; ?>
            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Upload Form -->
            <form action="<?php echo e(route('posts.upload')); ?>" method="POST" enctype="multipart/form-data" class="mb-4 border p-4 rounded bg-light">
                <?php echo csrf_field(); ?>
                <div class="row align-items-end">
                    <div class="col-md-5">
                        <label class="form-label fw-bold">Select File (CSV)</label>
                        <input type="file" name="file" class="form-control" required>
                    </div>
                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">Upload</button>
                    </div>
                   
                </div>
            </form>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    
   
</body>

</html>
<?php /**PATH C:\mysqlxampp\htdocs\laravel-yajra-datable\resources\views/upload.blade.php ENDPATH**/ ?>