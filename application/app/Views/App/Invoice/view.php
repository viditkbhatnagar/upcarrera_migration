<!-- start page title -->
<div class="row">
    <div class="col-12">
        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
            <h4 class="mb-sm-0"><?=$page_title ?? ''?></h4>

            <div class="page-title-right">
                <ol class="breadcrumb m-0">
                    <li class="breadcrumb-item"><a href="<?=base_url('app/dashboard/index')?>">Dashboard</a></li>
                    <li class="breadcrumb-item active"><?=$page_title ?? ''?></li>
                </ol>
            </div>

        </div>
    </div>
</div>
<?php
    $paid = 0;
    if(!empty($payments))
    {
        foreach($payments as $pay)
        { 
            $paid += $pay['paid_amount'];
        }
    }
    
    $bal = $view_data['payable_amount'] - $paid;

    if($bal == 0)
    {
        $status = '<span class="badge bg-success-subtle text-success fs-11" id="payment-status">Fully Paid</span>';
    }
    elseif($bal == $view_data['payable_amount'])
    {
        $status = '<span class="badge bg-danger-subtle text-danger fs-11" id="payment-status">Pending</span>';
    }
    else
    {
        $status = '<span class="badge bg-warning-subtle text-warning fs-11" id="payment-status">Partially Paid</span>';
    }

?>
<div class="row justify-content-center">
    <div class="col-xxl-9">
        <div class="card" id="demo">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card-header border-bottom-dashed p-4">
                        <div class="d-flex">
                            <div class="flex-grow-1">
                                <img src="<?=base_url(get_settings('site_logo'))?>" class="card-logo card-logo-dark" alt="logo dark" height="30" style="filter:invert(1)">
                                <img src="<?=base_url(get_settings('site_logo'))?>" class="card-logo card-logo-light" alt="logo light" height="30" style="filter:invert(1)">
                                <div class="mt-sm-5 mt-4">
                                    <h6 class="text-muted text-uppercase fw-semibold"><?= $view_data['name'] ?></h6>
                                    <p class="text-muted mb-1" id="address-details"><?= $view_data['email'] ?></p>
                                    <p class="text-muted mb-0" id="zip-code"><?= $view_data['code'] ?> <?= $view_data['phone'] ?></p>
                                </div>
                            </div>
                            <!--<div class="flex-shrink-0 mt-sm-0 mt-3">-->
                            <!--    <h6><span class="text-muted fw-normal">Legal Registration No:</span><span id="legal-register-no">987654</span></h6>-->
                            <!--    <h6><span class="text-muted fw-normal">Email:</span><span id="email">velzon@themesbrand.com</span></h6>-->
                            <!--    <h6><span class="text-muted fw-normal">Website:</span> <a href="https://themesbrand.com/" class="link-primary" target="_blank" id="website">www.themesbrand.com</a></h6>-->
                            <!--    <h6 class="mb-0"><span class="text-muted fw-normal">Contact No: </span><span id="contact-no"> +(01) 234 6789</span></h6>-->
                            <!--</div>-->
                        </div>
                    </div>
                    <!--end card-header-->
                </div><!--end col-->
                <div class="col-lg-12">
                    <div class="card-body p-4">
                        <div class="row g-3">
                            <div class="col-lg-3 col-6">
                                <p class="text-muted mb-2 text-uppercase fw-semibold">Invoice No</p>
                                <h5 class="fs-14 mb-0">#<span id="invoice-no"><?= $view_data['id'] ?></span></h5>
                            </div>
                            <!--end col-->
                            <div class="col-lg-3 col-6">
                                <p class="text-muted mb-2 text-uppercase fw-semibold">Date</p>
                                <h5 class="fs-14 mb-0"><span id="invoice-date"><?=date("d M, Y", strtotime($view_data['date']))?></span></h5>
                            </div>
                            <!--end col-->
                            <div class="col-lg-3 col-6">
                                <p class="text-muted mb-2 text-uppercase fw-semibold">Payment Status</p>
                                <?=$status?>
                            </div>
                            <!--end col-->
                            <div class="col-lg-3 col-6">
                                <p class="text-muted mb-2 text-uppercase fw-semibold">Total Amount</p>
                                <h5 class="fs-14 mb-0">$<span id="total-amount"><?= $view_data['payable_amount']?></span></h5>
                            </div>
                            <!--end col-->
                        </div>
                        <!--end row-->
                    </div>
                    <!--end card-body-->
                </div><!--end col-->
                <div class="col-lg-12 p-4 border-top border-top-dashed">
                    <div class="card-body p-4">
                        <div class="table-responsive">
                            <table class="table table-borderless text-center table-nowrap align-middle mb-0">
                                <thead>
                                    <tr class="table-active">
                                        <th scope="col" style="width: 50px;">#</th>
                                        <th scope="col">Payment Date</th>
                                        <th scope="col">Payment Type</th>
                                        <th scope="col">Reference No</th>
                                        <th scope="col" class="text-end">Amount</th>
                                    </tr>
                                </thead>
                                <tbody id="payments-list">
                                    <?php
                                    if (!empty($payments)) {
                                        $total = 0;
                                        $i = 1;
                                        foreach ($payments as $pay) { ?>
                                            <tr>
                                                <th scope="row"><?= $i ?></th>
                                                <td><?= date("d M, Y", strtotime($pay['payment_date'])) ?></td>
                                                <td><?= $pay['payment_type'] ?></td>
                                                <td><?= $pay['reference_no'] ?></td>
                                                <td class="text-end">₹ <?= number_format($pay['paid_amount'], 2) ?></td>
                                            </tr>
                                            <?php
                                            $i++;
                                            $total += $pay['paid_amount'];
                                        } ?>
                                        <tr class="border-top border-top-dashed fs-15">
                                            <th scope="row" colspan="4" class="border-0 text-end">Total</th>
                                            <td class="border-0 text-end"><h4 class="m-0 fw-semibold">₹ <?= number_format($total, 2) ?></h4></td>
                                        </tr>
                                    <?php
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!--<div class="mt-3">-->
                        <!--    <h6 class="text-muted text-uppercase fw-semibold mb-3">Payment Details:</h6>-->
                        <!--    <p class="text-muted mb-1">Payment Method: <span class="fw-medium" id="payment-method">Mastercard</span></p>-->
                        <!--    <p class="text-muted mb-1">Card Holder: <span class="fw-medium" id="card-holder-name">David Nichols</span></p>-->
                        <!--    <p class="text-muted mb-1">Card Number: <span class="fw-medium" id="card-number">xxx xxxx xxxx 1234</span></p>-->
                        <!--</div>-->
                        
                        <!--<div class="mt-4">-->
                        <!--    <div class="alert alert-info">-->
                        <!--        <p class="mb-0"><span class="fw-semibold">NOTES:</span>-->
                        <!--            <span id="note">All accounts are to be paid within 7 days from receipt of invoice. To be paid by cheque or-->
                        <!--                credit card or direct payment online. If the account is not paid within 7-->
                        <!--                days, the credit details supplied as confirmation of work undertaken-->
                        <!--                will be charged the agreed quoted fee noted above.-->
                        <!--            </span>-->
                        <!--        </p>-->
                        <!--    </div>-->
                        <!--</div>-->
                        <div class="hstack gap-2 justify-content-end d-print-none mt-4">
                            <a href="<?=base_url('app/invoice/index')?>" class="btn btn-secondary">
                                <i class="ri-arrow-go-back-line align-bottom me-1"></i> Back
                            </a>
                            <a href="javascript:window.print()" class="btn btn-success">
                                <i class="ri-printer-line align-bottom me-1"></i> Print
                            </a>
                        </div>
                        <!--<div class="hstack gap-2 justify-content-end d-print-none mt-4">-->
                        <!--    <a href="javascript:window.print()" class="btn btn-success"><i class="ri-printer-line align-bottom me-1"></i> Print</a>-->
                            <!--<a href="javascript:void(0);" class="btn btn-primary"><i class="ri-download-2-line align-bottom me-1"></i> Download</a>-->
                        <!--</div>-->
                    </div>
                </div><!--end col-->
            </div><!--end row-->
        </div>
        <!--end card-->
    </div>
    <!--end col-->
</div>




