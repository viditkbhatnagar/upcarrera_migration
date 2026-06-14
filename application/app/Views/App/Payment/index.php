<!-- Invoice Details Section -->
<div class="invoice-details card p-3 mb-4">
    <div class="card-header bg-primary ">
        <h5 class="card-title mb-0 text-white">Invoice Details</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-6">
                <p><strong>Invoice ID:</strong> #<?=$edit_data['id']?></p>
            </div>
            <div class="col-md-6 text-md-end">
                <p><strong>Total Amount:</strong> $<?=number_format($edit_data['payable_amount'], 2)?></p>
            </div>
            <div class="col-md-6">
                <p><strong>Balance Amount:</strong> $<?=number_format($balance_amount, 2)?></p>
            </div>
            <div class="col-md-6 text-md-end">
                <p><strong>Paid Amount:</strong> $<?=number_format($paid_amount, 2)?></p>
            </div>
        </div>
    </div>
</div>

<!-- Payments Table -->
<table id="" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
    <thead>
    <tr>
        <th style="width: 50px;">#</th>
        <th>Date</th>
        <th>Amount</th>
        <th>Type</th>
        <th>Reference No</th>
        <th style="width: 120px;">Action</th>
    </tr>
    </thead>
    <tbody>
        <?php
            if (isset($list_items) && !empty($list_items)) {
                foreach ($list_items as $key => $list_item) {
                    ?>
                    <tr>
                        <td><?=$key + 1?></td>
                        <td><?=$list_item['payment_date']?></td>
                        <td><?=$list_item['paid_amount']?></td>
                        <td><?=$list_item['payment_type']?></td>
                        <td><?=$list_item['reference_no']?></td>
                        <td>
                            <!--<a href="<?//=base_url('app/invoice/view/'.$invoice_id)?>" class="btn btn-sm btn-dark" title="View">-->
                            <!--    <i class="ri-eye-fill"></i>-->
                            <!--</a>-->
                            <a href="javascript:void(0)" class="btn btn-sm btn-danger" onclick="delete_modal('<?=base_url('app/payment/delete/'.$list_item['id'])?>')" title="Delete">
                                <i class="ri-delete-bin-fill"></i>
                            </a>
                        </td>
                    </tr>
                    <?php
                }
            } else {
            ?>
            <tr>
                <td colspan="6" class="text-center">No Payments Available</td>
            </tr>
        <?php
            }
        ?>
    </tbody>
</table>
<style>
    /* Invoice Details Card Styling */
.invoice-details .card {
    border-radius: 0.5rem;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}

.invoice-details .card-header {
    border-bottom: 1px solid rgba(0,0,0,0.125);
}

.invoice-details .card-body p {
    margin: 0.5rem 0;
}

.invoice-details .card-body .row p {
    font-size: 1rem;
    color: #495057;
}

.invoice-details .card-body .row p strong {
    color: #343a40;
}

</style>