<?php include('./header.php'); ?>

<div class="content-wrapper" style="min-height: 1524.44px;">
<script language="javascript" type="text/javascript">
    function filter(element) {
        var value = $(element).val();
        var search='';
		value=(value.toUpperCase());
        $("#theList > li").each(function() {
            if ($(this).text().toUpperCase().search(value) > -1) {
                $(this).show();
            }
            else {
                $(this).hide();
            }
        });
    }
</script><!-- Main content -->
        <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-6">
          <!-- general form elements -->
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Transport Master</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form role="form" method="post" action="index.php?opt=masterTransport">
              <div class="box-body">
                <div class="form-group">
                	
                	                  <label>Pick Point Name</label>
                  <input type="hidden" name="id" value="<br />
<b>Warning</b>:  Undefined variable $data in <b>/home3/ggsicc/montessorischool.org.in/admin/include/masterTransport.php</b> on line <b>50</b><br />
<br />
<b>Warning</b>:  Trying to access array offset on value of type null in <b>/home3/ggsicc/montessorischool.org.in/admin/include/masterTransport.php</b> on line <b>50</b><br />
">
                  <input type="text" class="form-control" name="pickpoint" placeholder="Location Name" value="" required="">
                  <label>Distance</label>
                  <input type="text" class="form-control" name="distance" placeholder="Distance from School" value="">
                  <label>Monthly Charge</label>
                  <input type="number" class="form-control" name="charge" min="0" max="1000000" step="1" placeholder="Monthly Transport Charge" value="" required="">
					<!--
					<label>Session</label>
					                  <select name='session' class='' ><option value='All'>All</option><option value=1>2022-23</option><option value=2>2023-24</option><option value=3 selected>2024-25</option><option value=4>2025-26</option></select>                 -->

                  <input type="hidden" name="act" value="new">
                </div>
              </div>
              <!-- /.box-body -->

              <div class="box-footer">
                <button type="submit" class="btn btn-primary">Save Transport Details</button>
              </div>
            </form>
         </div>
 	    </div>
     </div>
    </section>     
    
	<!-- Main content for Table -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Transport Location List </h3>
            </div>
            <!-- /.box-header -->
             <div class="box-body">
              <div id="example1_wrapper" class="dataTables_wrapper form-inline dt-bootstrap"><div class="row"><div class="col-sm-6"><div class="dataTables_length" id="example1_length"><label>Show <select name="example1_length" aria-controls="example1" class="form-control input-sm"><option value="10">10</option><option value="25">25</option><option value="50">50</option><option value="100">100</option></select> entries</label></div></div><div class="col-sm-6"><div id="example1_filter" class="dataTables_filter"><label>Search:<input type="search" class="form-control input-sm" placeholder="" aria-controls="example1"></label></div></div></div><div class="row"><div class="col-sm-12"><table id="example1" class="table table-bordered table-striped dataTable" role="grid" aria-describedby="example1_info">
                <thead>
                <tr role="row"><th class="sorting_asc" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-sort="ascending" aria-label="ID: activate to sort column descending" style="width: 23.9688px;">ID</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Pick Point: activate to sort column ascending" style="width: 154.016px;">Pick Point</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Distance: activate to sort column ascending" style="width: 71.6406px;">Distance</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Monthly Charge: activate to sort column ascending" style="width: 125.75px;">Monthly Charge</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Action: activate to sort column ascending" style="width: 55.625px;">Action</th></tr>
                </thead>
                <tbody>
            						
				                <tr role="row" class="odd">
	                  <td class="sorting_1">1</td>
	                  <td>00_No Transport Service</td>
	                  <td>0</td>
	                  <td>0</td>
	                  <td>	                  </td>
	                </tr></tbody>
                <tfoot>
                <tr><th rowspan="1" colspan="1">ID</th><th rowspan="1" colspan="1">Pick Point</th><th rowspan="1" colspan="1">Distance</th><th rowspan="1" colspan="1">Monthly Charge</th><th rowspan="1" colspan="1">Action</th></tr>
                
                </tfoot>
              </table></div></div><div class="row"><div class="col-sm-5"><div class="dataTables_info" id="example1_info" role="status" aria-live="polite">Showing 1 to 1 of 1 entries</div></div><div class="col-sm-7"><div class="dataTables_paginate paging_simple_numbers" id="example1_paginate"><ul class="pagination"><li class="paginate_button previous disabled" id="example1_previous"><a href="#" aria-controls="example1" data-dt-idx="0" tabindex="0">Previous</a></li><li class="paginate_button active"><a href="#" aria-controls="example1" data-dt-idx="1" tabindex="0">1</a></li><li class="paginate_button next disabled" id="example1_next"><a href="#" aria-controls="example1" data-dt-idx="2" tabindex="0">Next</a></li></ul></div></div></div></div>
            </div>
          </div>
       </div>
    </div>
</section>  

<!-- DataTables -->
<script src="bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<!-- page script for Table-->
<script>
  $(function () {
    $('#example1').DataTable()
    $('#example2').DataTable({
      'paging'      : true,
      'lengthChange': false,
      'searching'   : false,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false
    })
  })
</script>
</div>


<?php include('./footer.php'); ?>