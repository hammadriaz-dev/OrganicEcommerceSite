
<?php $__env->startSection('title','Incomplete Orders'); ?>
<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    
    <!-- Page Title -->
    <div class="row">
        <div class="col-12">
            <div class="page-title-box">
                <h4 class="page-title">
                    Incomplete Orders (<?php echo e($show_data->total()); ?>)
                </h4>
            </div>
        </div>
    </div>       

   <div class="row order_page">
    <div class="col-12">
        <div class="card">
            <div class="card-body">

                <!-- Search -->
                <div class="row mb-3">
                    <div class="col-sm-4 offset-sm-8">
                        <form method="GET">
                            <div class="form-group d-flex">
                                <input type="text" name="keyword" 
                                       value="<?php echo e(request('keyword')); ?>" 
                                       class="form-control"
                                       placeholder="Search by name or phone">
                                <button class="btn btn-info rounded-pill ms-2">
                                    Search
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-striped w-100">
                        <thead>
                            <tr>
                                <th style="width:5%">SL</th>
                                <th style="width:15%">Date</th>
                                <th style="width:20%">Customer</th>
                                <th style="width:15%">Phone</th>
                                <th style="width:20%">Email</th>
                                <th style="width:10%">Products</th>
                                <th style="width:10%">Status</th>
                                <th style="width:5%">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $show_data; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr>
                                <td><?php echo e($loop->iteration); ?></td>

                                <td>
                                    <?php echo e(date('d-m-Y', strtotime($value->created_at))); ?> <br>
                                    <?php echo e(date('h:i:s a', strtotime($value->created_at))); ?>

                                </td>

                                <td>
                                    <strong><?php echo e($value->name); ?></strong>
                                </td>

                                <td><?php echo e($value->phone); ?></td>

                                <td><?php echo e($value->email ?? 'N/A'); ?></td>

                                <td>
                                    <?php if($value->cart): ?>
                                        <?php echo e(count($value->cart)); ?> Items
                                    <?php else: ?>
                                        0
                                    <?php endif; ?>
                                </td>

                                <td>
                                    <span class="badge bg-danger">
                                        INCOMPLETE
                                    </span>
                                </td>

                                <td>
                                    <div class="button-list custom-btn-list">
                                        <a href="<?php echo e(route('admin.incomplete_orders.show',$value->id)); ?>" 
                                           title="View">
                                           <i class="fe-eye"></i>
                                        </a>

                                        <form method="POST" 
                                              action="<?php echo e(route('admin.incomplete_orders.destroy')); ?>" 
                                              class="d-inline">
                                            <?php echo csrf_field(); ?>
                                            <input type="hidden" name="id" value="<?php echo e($value->id); ?>">
                                            <button type="submit" 
                                                    class="delete-confirm"
                                                    title="Delete">
                                                <i class="fe-trash-2"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="8" class="text-center">
                                    No Incomplete Orders Found
                                </td>
                            </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="custom-paginate">
                    <?php echo e($show_data->links('pagination::bootstrap-4')); ?>

                </div>

            </div>
        </div>
    </div>
   </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('backEnd.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\LAPTOP ZONE\Downloads\web\shop1.coderzones.com\public_html\resources\views/backEnd/incomplete_orders/index.blade.php ENDPATH**/ ?>