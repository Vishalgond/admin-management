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
	        <div class="col-md-12">
	          <!-- general form elements -->
	          <div class="box box-primary">
	            <div class="box-header with-border">
	              <h3 class="box-title">Fee Item</h3>
	            </div>
	            <!-- /.box-header -->
	            <!-- form start -->
	            <form role="form" method="post" action="index.php?opt=masterFeeItem">
	              <div class="box-body">
	                <div class="form-group">
	                	
	                		                	<div class="col-md-5">
		                  <label>Fee Item Name</label>
		                  <select name="id" class="form-control" required="">
		                  	<option value="1">Admission Fee</option><option value="14">Development Fee</option><option value="20">Electricity </option><option value="3">Exam Fee</option><option value="26">I Card </option><option value="2">Monthly Fee</option><option value="4">Other Fee</option><option value="19">Smart &amp; computer class</option><option value="0">Transport Fee</option>		                  </select>
		                </div>
		                <div class="col-md-5">
		                
		                  <label>Payment Frequency</label>
		                  <select name="frequency" class="form-control" id="frequency">
								<option>Annual</option>
								<option>Bi Monthly</option>
								<option>Half Yearly</option>
								<option>Monthly</option>
								<option>One Time</option>
								<option>Quaterly</option>
								<option>Four Monthly</option>
							</select> 
		                  
		                  <input type="hidden" name="act" value="new">
		                
		               </div>
		               <div class="col-md-2">
		               	    <br><button type="submit" class="btn btn-primary">Save</button>
		               </div>
	                </div>
	              </div>
	              <!-- /.box-body -->
					<div class="row">
		               	<div class="col-md-3"><input type="checkbox" id="chkApr" class="myCheckBox" name="chkMonth[]" checked="" value="1"> Apr</div>
		               	<div class="col-md-3"><input type="checkbox" id="chkMay" class="myCheckBox" name="chkMonth[]" value="2"> May</div>
		               	<div class="col-md-3"><input type="checkbox" id="chkJun" class="myCheckBox" name="chkMonth[]" value="3"> Jun</div>
		               	<div class="col-md-3"><input type="checkbox" id="chkJul" class="myCheckBox" name="chkMonth[]" value="4"> Jul</div>
		               	<div class="col-md-3"><input type="checkbox" id="chkAug" class="myCheckBox" name="chkMonth[]" value="5"> Aug</div>
		               	<div class="col-md-3"><input type="checkbox" id="chkSep" class="myCheckBox" name="chkMonth[]" value="6"> Sep</div>
		               	<div class="col-md-3"><input type="checkbox" id="chkOct" class="myCheckBox" name="chkMonth[]" value="7"> Oct</div>
		               	<div class="col-md-3"><input type="checkbox" id="chkNov" class="myCheckBox" name="chkMonth[]" value="8"> Nov</div>
		               	<div class="col-md-3"><input type="checkbox" id="chkDec" class="myCheckBox" name="chkMonth[]" value="9"> Dec</div>
		               	<div class="col-md-3"><input type="checkbox" id="chkJan" class="myCheckBox" name="chkMonth[]" value="10"> Jan</div>
		               	<div class="col-md-3"><input type="checkbox" id="chkFeb" class="myCheckBox" name="chkMonth[]" value="11"> Feb</div>
		               	<div class="col-md-3"><input type="checkbox" id="chkMar" class="myCheckBox" name="chkMonth[]" value="12"> Mar</div>
		               	
	               </div>
	              
	            </form>
	         </div>
	 	    </div>
	     </div>
	    </section>     
	    <script src="js/feeScript.js"></script>
		
	    
	<!-- Main content for Table -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Fee Main Ledger Item List </h3>
            </div>
            <!-- /.box-header -->
             <div class="box-body">
              <div id="example1_wrapper" class="dataTables_wrapper form-inline dt-bootstrap"><div class="row"><div class="col-sm-6"><div class="dataTables_length" id="example1_length"><label>Show <select name="example1_length" aria-controls="example1" class="form-control input-sm"><option value="10">10</option><option value="25">25</option><option value="50">50</option><option value="100">100</option></select> entries</label></div></div><div class="col-sm-6"><div id="example1_filter" class="dataTables_filter"><label>Search:<input type="search" class="form-control input-sm" placeholder="" aria-controls="example1"></label></div></div></div><div class="row"><div class="col-sm-12"><table id="example1" class="table table-bordered table-striped dataTable" role="grid" aria-describedby="example1_info">
                <thead>
                <tr role="row"><th class="sorting_asc" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Fee Item : activate to sort column descending" style="width: 28.5781px;">Fee Item </th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Apr: activate to sort column ascending" style="width: 21.625px;">Apr</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="May: activate to sort column ascending" style="width: 25.3438px;">May</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Jun: activate to sort column ascending" style="width: 23.0938px;">Jun</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Jul: activate to sort column ascending" style="width: 19.0938px;">Jul</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Aug: activate to sort column ascending" style="width: 23.4531px;">Aug</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Sep: activate to sort column ascending" style="width: 23.0625px;">Sep</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Oct: activate to sort column ascending" style="width: 21.3438px;">Oct</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Nov: activate to sort column ascending" style="width: 24.2969px;">Nov</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Dec: activate to sort column ascending" style="width: 22.6875px;">Dec</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Jan: activate to sort column ascending" style="width: 22.5156px;">Jan</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Feb: activate to sort column ascending" style="width: 22.3594px;">Feb</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Mar: activate to sort column ascending" style="width: 23.625px;">Mar</th></tr>
                </thead>
                <tbody>
            	                <tr class="odd"><td valign="top" colspan="13" class="dataTables_empty">No data available in table</td></tr></tbody>
                <tfoot>
                <tr><th rowspan="1" colspan="1">Fee Item </th><th rowspan="1" colspan="1">Apr</th><th rowspan="1" colspan="1">May</th><th rowspan="1" colspan="1">Jun</th><th rowspan="1" colspan="1">Jul</th><th rowspan="1" colspan="1">Aug</th><th rowspan="1" colspan="1">Sep</th><th rowspan="1" colspan="1">Oct</th><th rowspan="1" colspan="1">Nov</th><th rowspan="1" colspan="1">Dec</th><th rowspan="1" colspan="1">Jan</th><th rowspan="1" colspan="1">Feb</th><th rowspan="1" colspan="1">Mar</th></tr>
                
                </tfoot>
              </table></div></div><div class="row"><div class="col-sm-5"><div class="dataTables_info" id="example1_info" role="status" aria-live="polite">Showing 0 to 0 of 0 entries</div></div><div class="col-sm-7"><div class="dataTables_paginate paging_simple_numbers" id="example1_paginate"><ul class="pagination"><li class="paginate_button previous disabled" id="example1_previous"><a href="#" aria-controls="example1" data-dt-idx="0" tabindex="0">Previous</a></li><li class="paginate_button next disabled" id="example1_next"><a href="#" aria-controls="example1" data-dt-idx="1" tabindex="0">Next</a></li></ul></div></div></div></div>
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