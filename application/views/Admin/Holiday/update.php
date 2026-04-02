<div class="modal-dialog" role="document" data-backdrop="false">
    <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="modalTitle"><b>Update Holiday</b> </h5>
            <button type="button" class="close no-print" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        </div>
        <form name="update_form" class="from-horizontal update_form" method="post" action="<?php echo base_url('Admin/Holiday/update_holiday/' . $sno); ?>" enctype="multipart/form-data">
            <div class="row modal-padding">
                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Holiday Date</label>
                        <input type="date" class="form-control datepicker" name="holiday_date" id="" placeholder="Holiday Date" value="<?php echo $holiday_details['date']; ?>" required>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Holiday Description</label>
                        <input type="text" class="form-control " name="holiday_desc" id="" placeholder="Holiday Description" value="<?php echo $holiday_details['desc']; ?>" required>
                    </div>
                </div>

                <div class="col-sm-12">
                    <div class="form-group">
                        <label>Holiday Short</label>
                        <input type="text" class="form-control " name="holiday_short" id="" placeholder="Holiday Short" value="<?php echo $holiday_details['short']; ?>" required>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button class="btn btn-primary no-print status_submit " id="update_statue" type="submit"><i class="fa fa-print"></i> Submit </button>
                <button type="button" class="btn btn-default no-print" data-dismiss="modal">Close</button>
            </div>
        </form>
    </div>
</div>