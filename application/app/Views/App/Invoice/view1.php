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
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            
            
           <div class="card-body">
        <form class="form-horizontal" method="post" enctype="multipart/form-data">
            <div class="row" style="margin: 0!important;">
                <div class="clearfix shadow-pro p-2" style="width:100%; padding-left:10%">
                    <div id="printablediv">
                        <section class="content invoice p-4">
                            <div class="row">
                                <table width="100%">
                                    <tbody>
                                        <tr>
                                            <td>
                                                <h2>
                                                    <img src="<?= base_url('assets/app/images/aimbridge_logo.png') ?>" width="25px" height="25px" style="width: 10%;height: auto;margin: 0 auto; display: block;" alt="">
                                                </h2>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div class="row invoice-info p-5">

                                <div class="col-md-6 invoice-col" style="font-size: 16px;">
                                    To <address>
                                        <strong><?= $student_list[$view_data['user_id']] ?></strong><br>
                                        <strong>Course</strong> :<?= $course_name[$view_data['course_id']] ?><br>
                                    </address>
                                </div><!-- /.col -->
                                <div class="col-sm-2 invoice-col" style="font-size: 16px;"></div>
                                <div class="col-sm-4 invoice-col" style="font-size: 16px;">
                                    <b>Invoice #<?= $view_data['id'] ?></b><br>
                                    Payment Status : <span class="text-green"></span>
                                </div>
                            </div>

                            <br>

                            <div class="row">
                                <div class="col-12">
                                    <div class="table-responsive">
                                        <table class="table table-bordered product-style" style="width:100%">
                                            <thead>
                                                <tr>
                                                    <th class="col-lg-2">#</th>
                                                    <th class="col-lg-2">Amount</th>
                                                    
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td data-title="#">1</td>


                                                    <td data-title="Amount"> <?=$view_data['amount']?> </td>


                                                </tr>
                                            </tbody>
                                            <tfoot>
                                                <tr>
                                               
                                            </tfoot>
                                        </table>
                                    </div>
                                </div>

                                <div class="col-12 pull-right" style="text-align:right">
                                    <div class="well well-sm">
                                        <p>
                                            Create By : Aimbridge<br>
                                            Date : <?= date('j M Y', strtotime($view_data['created_on']))?></p>
                                    </div>
                                </div>
                            </div>


                            <!-- this row will not appear when printing -->
                        </section><!-- /.content -->
                    </div>
                </div>
            </div>
        </form>
    </div>
        </div>
    </div>
</div><!--end row-->





