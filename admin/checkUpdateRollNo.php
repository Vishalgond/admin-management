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
  <!-- Main content for Table -->
	<section class="">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
          	<form method="post" action="index.php?opt=checkUpdateRollNo">
          		<table class="table table-bordered table-striped">
          			<tbody>
          				<tr>
	          				<th>Session</th>
	          					          				<td><select name="session" class="form-control"><option value="1">2022-23</option><option value="2">2023-24</option><option value="3" selected="">2024-25</option><option value="4">2025-26</option></select></td>
	          				<th>Class</th>
	          				<td><select name="class" class="form-control"><option value="14">10th</option><option value="4">1st</option><option value="5">2nd</option><option value="6">3rd</option><option value="7">4th</option><option value="8">5th</option><option value="9">6th</option><option value="10">7th</option><option value="11">8th</option><option value="13">9th</option><option value="2">LKG</option><option value="1" selected="">Nursery</option><option value="3">UKG</option></select></td>
	          				<th>Session</th>
	          				<td><select name="section" class="form-control"><option value="1" selected="">A</option><option value="2">B</option><option value="3">C</option></select></td>
	          				<td><button type="submit" class="btn btn-primary btn-md">FILTER</button></td>
	          			</tr>	
          			</tbody>
          		</table>
          	</form>
    	  </div>
    	</div>
      </div>
    </section>
        		<section class="content">
		      <div class="row">
		        <div class="col-xs-12">
		          <form action="index.php?opt=checkUpdateRollNo" method="post">
		          <div class="box">
		          	<!-- /.box-header -->
		            					<h3>Session : 2024-25 || Class : Nursery || Section : A </h3>
					<input type="hidden" name="session" value="3">
					<input type="hidden" name="class" value="1">
					<input type="hidden" name="section" value="1">
					
		             <div class="box-body">
		             			              <div id="example1_wrapper" class="dataTables_wrapper form-inline dt-bootstrap"><div class="row"><div class="col-sm-6"><div class="dataTables_length" id="example1_length"><label>Show <select name="example1_length" aria-controls="example1" class="form-control input-sm"><option value="10">10</option><option value="25">25</option><option value="50">50</option><option value="100">100</option></select> entries</label></div></div><div class="col-sm-6"><div id="example1_filter" class="dataTables_filter"><label>Search:<input type="search" class="form-control input-sm" placeholder="" aria-controls="example1"></label></div></div></div><div class="row"><div class="col-sm-12"><table id="example1" class="table table-bordered table-striped dataTable" role="grid" aria-describedby="example1_info">
		                <thead>
		                <tr role="row"><th class="sorting_asc" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Sr.: activate to sort column descending" style="width: 36.125px;">Sr.</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Name: activate to sort column ascending" style="width: 62.7812px;">Name</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="FatherName: activate to sort column ascending" style="width: 117.25px;">FatherName</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Gender: activate to sort column ascending" style="width: 75.125px;">Gender</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Correct Roll No: activate to sort column ascending" style="width: 139.719px;">Correct Roll No</th></tr>		                </thead>
		                <tbody>
		            			                <tr class="odd"><td valign="top" colspan="5" class="dataTables_empty">No data available in table</td></tr></tbody>
		                <tfoot>
		                <tr><th rowspan="1" colspan="1">Sr.</th><th rowspan="1" colspan="1">Name</th><th rowspan="1" colspan="1">FatherName</th><th rowspan="1" colspan="1">Gender</th><th rowspan="1" colspan="1">Correct Roll No</th></tr>		                
		                </tfoot>
		              </table></div></div><div class="row"><div class="col-sm-5"><div class="dataTables_info" id="example1_info" role="status" aria-live="polite">Showing 0 to 0 of 0 entries</div></div><div class="col-sm-7"><div class="dataTables_paginate paging_simple_numbers" id="example1_paginate"><ul class="pagination"><li class="paginate_button previous disabled" id="example1_previous"><a href="#" aria-controls="example1" data-dt-idx="0" tabindex="0">Previous</a></li><li class="paginate_button next disabled" id="example1_next"><a href="#" aria-controls="example1" data-dt-idx="1" tabindex="0">Next</a></li></ul></div></div></div></div>
		            </div>
		          </div>
		          <input type="submit" class="btn btn-success" value="Update Roll No" name="updateRollNo">
		          </form>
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