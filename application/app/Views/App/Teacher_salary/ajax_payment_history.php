<!-- Payments Table -->
<div class="row p-2 d-flex justify-content-end">
    <input id="monthYearPicker" class="form-control w-25" type="month" name="month" value="<?=date('Y-m')?>">
    <!-- Hidden input for teacher_id -->
</div>

<div class="row p-2">
    <table id="paymentTable" class="data_table_basic table table-bordered nowrap table-striped align-middle" style="width:100%">
        <thead>
            <tr>
                <th style="width: 50px;">#</th>
                <th>Date</th>
                <th>Amount</th>
                <th>Type</th>
                <th>Reference No</th>
                <!--<th style="width: 120px;">Action</th>-->
            </tr>
        </thead>
        <tbody id="paymentTableBody">
            <tr>
                <td colspan="5" class="text-center">No Payments Available</td>
            </tr>
        </tbody>
    </table>
</div>

<script>
    $(document).ready(function() {
        // Function to fetch and populate payment data
        function fetchPayments() {
            var selectedMonthYear = $('#monthYearPicker').val();
            var teacherId = <?=$teacher_id?>;
            
            $.ajax({
                url: '<?=base_url('app/teacher_salary/get_teacher_salary_by_month')?>',
                type: 'POST',
                data: {
                    monthYear: selectedMonthYear,
                    teacher_id: teacherId
                },
                dataType: 'json',
                success: function(response) {
                    var tbody = $('#paymentTableBody');
                    tbody.empty();

                    if (response.list_items && response.list_items.length > 0) {
                        $.each(response.list_items, function(key, item) {
                            var row = '<tr>'+
                                        '<td>'+(key + 1)+'</td>'+
                                        '<td>'+ new Date(item.payment_date).toLocaleDateString() +'</td>'+
                                        '<td>'+ item.paid_amount +'</td>'+
                                        '<td>'+ item.payment_type +'</td>'+
                                        '<td>'+ item.reference_no +'</td>'+
                                      '</tr>';
                            tbody.append(row);
                        });
                    } else {
                        tbody.append('<tr><td colspan="5" class="text-center">No Payments Available</td></tr>');
                    }
                },
                error: function() {
                    console.log('An error occurred while fetching data.');
                }
            });
        }

        // Bind change event to the month-year picker
        $('#monthYearPicker').change(function() {
            fetchPayments();
        });

        // Fetch payments on page load with default value
        fetchPayments();
    });
</script>

