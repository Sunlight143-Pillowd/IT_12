<!DOCTYPE html>
<html lang="en">
<head>
    <?php
        $buildAmount = $pcBuild->user_id !== null && $pcBuild->estimated_cost !== null
            ? (float) $pcBuild->estimated_cost
            : (float) $pcBuild->total_cost;
        $buildVat = \App\Support\PhilippineVat::breakdown($buildAmount);
    ?>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?php echo e($pcBuild->build_number); ?> - PC Build</title>
    <style>
        body { font-family: Arial, sans-serif; color: #111827; margin: 24px; }
        .header { border-bottom: 2px solid #111827; padding-bottom: 12px; margin-bottom: 20px; }
        .title { font-size: 24px; font-weight: 700; }
        .meta { display: grid; grid-template-columns: repeat(2, minmax(180px, 1fr)); gap: 12px; margin: 16px 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #d1d5db; padding: 10px; text-align: left; }
        th { background: #f3f4f6; }
        .total { margin-top: 16px; font-weight: 700; text-align: right; }
        @media print { body { margin: 0; } }
    </style>
</head>
<body>
    <div class="header">
        <div class="title">Davao Boss Computer</div>
        <div style="margin-top: 6px; font-size: 12px; color: #4b5563;">PC Build Sheet</div>
    </div>

    <div class="meta">
        <div><strong>Build Number:</strong> <?php echo e($pcBuild->build_number); ?></div>
        <div><strong>Date:</strong> <?php echo e($pcBuild->created_at->format('F d, Y')); ?></div>
        <div><strong>Customer:</strong> <?php echo e($pcBuild->customer_name ?: 'Customer not recorded'); ?></div>
        <div><strong>Status:</strong> <?php echo e($pcBuild->status); ?></div>
    </div>

    <table>
        <thead>
            <tr>
                <th>Component</th>
                <th>Qty</th>
                <th>Unit Price</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php $__currentLoopData = $pcBuild->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td>
                        <?php echo e($item->product->name); ?>

                        <?php if($pcBuild->sale): ?>
                            <?php $__currentLoopData = $pcBuild->sale->items->where('product_id', $item->product_id); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $saleItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $__currentLoopData = $saleItem->units; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $unit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <div style="margin-top: 4px; font-size: 12px; color: #4b5563;">Serial: <?php echo e($unit->serial_number ?: 'Not recorded'); ?></div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <?php endif; ?>
                    </td>
                    <td><?php echo e($item->quantity); ?></td>
                    <td>₱<?php echo e(number_format($item->unit_price, 2)); ?></td>
                    <td>₱<?php echo e(number_format($item->subtotal, 2)); ?></td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
    </table>

    <div class="total">
        <?php if($pcBuild->user_id !== null): ?>
            <?php if($pcBuild->estimated_cost !== null): ?>
                <div>Amount before VAT: ₱<?php echo e(number_format($buildVat['net'], 2)); ?></div>
                <div>VAT (12%, included): ₱<?php echo e(number_format($buildVat['vat'], 2)); ?></div>
                <div>Estimated price: ₱<?php echo e(number_format($buildVat['total'], 2)); ?> (VAT included)</div>
            <?php else: ?>
                Quote pending
            <?php endif; ?>
        <?php else: ?>
            <div>Amount before VAT: ₱<?php echo e(number_format($buildVat['net'], 2)); ?></div>
            <div>VAT (12%, included): ₱<?php echo e(number_format($buildVat['vat'], 2)); ?></div>
            <div>Total: ₱<?php echo e(number_format($buildVat['total'], 2)); ?> (VAT included)</div>
        <?php endif; ?>
    </div>

    <?php if($pcBuild->notes): ?>
        <div style="margin-top: 20px; border-top: 1px solid #d1d5db; padding-top: 12px;">
            <strong>Notes:</strong><br />
            <?php echo e($pcBuild->notes); ?>

        </div>
    <?php endif; ?>
</body>
</html>
<?php /**PATH C:\Users\ADMIN\Desktop\IT14\IT_12\resources\views/build-pc-print.blade.php ENDPATH**/ ?>