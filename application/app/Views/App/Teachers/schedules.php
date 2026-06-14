<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header">
                <div class="row">
                    <div class="col-8">
                        <h5 class="card-title mb-0">Schedules of <?=$teacher_name ?? ''?></h5>
                    </div>
                    <div class="col-4 text-end">
                        <a href="<?= base_url('app/teachers/index') ?>" class="btn btn-md btn-outline-secondary"><i class="ri-arrow-go-back-fill"></i> Back</a>
                    </div>
                </div>
            </div>
            <div class="container mt-5">
                <div id="calendar"></div>
            </div>
        </div>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#calendar').fullCalendar({
            defaultView: 'agendaWeek',
            editable: false,  // Disable dragging and resizing
            selectable: false, // Disable selection of slots
            header: {
                left: 'prev,next today',
                center: 'title',
                right: ''
                // right: 'agendaWeek'
            },
            slotDuration: '00:10:00', // Set the slot duration to 30 minutes
            scrollTime: '00:00', // Scroll to the start of the day (optional)
            views: {
                agendaWeek: {
                    slotDuration: '00:20:00' // Set slot duration for agendaWeek view
                },
                agendaDay: {
                    slotDuration: '00:20:00' // Set slot duration for agendaDay view
                }
            },
            events: <?= json_encode($events) ?>,  // Pass PHP array as JSON to FullCalendar

            // Customize how events are rendered
            eventRender: function(event, element) {
                var startTime = moment(event.start).format('hh:mm A');
                var endTime = moment(event.end).format('hh:mm A');
                var eventId = event.id;

                var customHtml = '<div class="event-content">' +
                    '<button class="btn btn-sm btn-danger delete-event" data-id="' + eventId + '">&times;</button>' +
                    '<div class="event-title">Available</div>' +
                    // '<span style="font-size:10px">' + startTime + ' - ' + endTime + '</span>' +
                '</div>';

                // Set the custom HTML in the event element
                $(element).html(customHtml);

                // Optionally, you can also use tooltip for additional information
                var toolTip = '<div>' +
                    '<div class="event-title">Available</div>' +
                    '<span style="font-size:10px">' + startTime + ' - ' + endTime + '</span>' +
                '</div>';

                $(element).tooltip({
                    title: toolTip,
                    html: true
                });
            },

            // Handle event click for editing
            eventClick: function(calEvent, jsEvent, view) {
                // Prevent the click event on the calendar from triggering when the delete button is clicked
                if ($(jsEvent.target).hasClass('delete-event')) {
                    return; // Do nothing
                }
                
                var eventId = calEvent.id;
                // Trigger the edit modal or redirect to the edit page
                show_small_modal('<?= base_url('app/schedules/ajax_edit/') ?>' + eventId, 'Edit Slot');
            }
        });

        // Handle delete button click
        $('#calendar').on('click', '.delete-event', function(e) {
            e.stopPropagation(); // Prevents the click from bubbling up to the eventClick handler
            var eventId = $(this).data('id');
            // Trigger the delete modal
            delete_modal('<?= base_url('app/schedules/delete/') ?>' + eventId);
        });
    });
</script>


<style>
    
    .delete-event {
        position: absolute;
        top: 0px; /* Adjusted to be further from the top */
        right: 0px; /* Adjusted to be further from the right */
        background: red;
        color: white;
        border: none;
        border-radius: 50%;
        font-size: 10px !important;
        width: 20px;
        height: 20px !important;
        line-height: 20px;
        text-align: center;
        cursor: pointer !important;
        z-index: 1000; /* Ensures button is above other elements */
    }
    
    .delete-event:hover {
        background: darkred;
    }
    
    .event-title {
        margin-right: 30px; /* Adjust margin to fit the cross icon */
    }


</style>