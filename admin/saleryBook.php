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
          	<form method="post">
          		<table class="table table-bordered table-striped">
          			<tbody>
          				<tr>
	          				<th>Date Range</th>
	          				<th class="text-right">Start Date</th>
	          				<td><div class="input-group date">
				                  <div class="input-group-addon">
				                    <i class="fa fa-calendar"></i>
				                  </div>
				                  <input required="" class="form-control datepicker-example" type="date" value="2025-02-28" name="fromDate">
				                </div>
							</td>
	          				<th>End Date</th>
	          				<td><div class="input-group date">
	          					<div class="input-group-addon">
				                    <i class="fa fa-calendar"></i>
				                  </div>
				                  <input required="" class="form-control datepicker-example" type="date" value="2025-02-28" name="toDate">
				                </div>
	          				</td>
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
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Salary Book <a href="index.php?opt=listStaffForSalery" class="btn btn-success btn-xs">New Salery</a></h3>
              
            </div>
            <!-- /.box-header -->
             <div class="box-body">
			 <div id="example1_wrapper" class="dataTables_wrapper dt-bootstrap4"><div class="dt-buttons btn-group flex-wrap">               <div class="btn-group"><button class="btn btn-secondary buttons-collection dropdown-toggle buttons-colvis" tabindex="0" aria-controls="example1" type="button" aria-haspopup="true" aria-expanded="false"><span>Column visibility</span></button></div> <button class="btn btn-secondary buttons-copy buttons-html5" tabindex="0" aria-controls="example1" type="button"><span>Copy</span></button> <button class="btn btn-secondary buttons-excel buttons-html5" tabindex="0" aria-controls="example1" type="button"><span>Excel</span></button> <button class="btn btn-secondary buttons-csv buttons-html5" tabindex="0" aria-controls="example1" type="button"><span>CSV</span></button> <button class="btn btn-secondary buttons-pdf buttons-html5" tabindex="0" aria-controls="example1" type="button"><span>PDF</span></button> <button class="btn btn-secondary buttons-print" tabindex="0" aria-controls="example1" type="button"><span>Print</span></button> </div><div id="example1_filter" class="dataTables_filter"><label>Search:<input type="search" class="form-control form-control-sm" placeholder="" aria-controls="example1"></label></div><table id="example1" class="table table-bordered table-striped dataTable" role="grid" aria-describedby="example1_info">
				                <thead>
					<tr role="row"><th class="sorting_asc" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-sort="ascending" aria-label="No: activate to sort column descending" style="width: 17.0938px;">No</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Date: activate to sort column ascending" style="width: 28.3906px;">Date</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Name: activate to sort column ascending" style="width: 35.9531px;">Name</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Post: activate to sort column ascending" style="width: 27.0469px;">Post</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Basic: activate to sort column ascending" style="width: 32.4531px;">Basic</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Month: activate to sort column ascending" style="width: 39.8125px;">Month</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Total DAY: activate to sort column ascending" style="width: 30.5938px;">Total DAY</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Abs.: activate to sort column ascending" style="width: 26.3906px;">Abs.</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Salary: activate to sort column ascending" style="width: 39.5156px;">Salary</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Old.Bal.: activate to sort column ascending" style="width: 49.8594px;">Old.Bal.</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Bonus: activate to sort column ascending" style="width: 38.4062px;">Bonus</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Deduct: activate to sort column ascending" style="width: 43.8906px;">Deduct</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Gross: activate to sort column ascending" style="width: 34.4688px;">Gross</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Paid: activate to sort column ascending" style="width: 27.1406px;">Paid</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Bal.: activate to sort column ascending" style="width: 24.0625px;">Bal.</th></tr>                </thead>
                <tbody>
            	                <tr class="odd"><td valign="top" colspan="15" class="dataTables_empty">No data available in table</td></tr></tbody>
                <tfoot>
                	<tr><th rowspan="1" colspan="1"></th><th rowspan="1" colspan="1"></th><th rowspan="1" colspan="1"></th><th rowspan="1" colspan="1"></th><th rowspan="1" colspan="1"></th><th rowspan="1" colspan="1">Total</th><th rowspan="1" colspan="1">0</th><th rowspan="1" colspan="1"></th><th rowspan="1" colspan="1">0</th><th rowspan="1" colspan="1">0</th><th rowspan="1" colspan="1">0</th><th rowspan="1" colspan="1">0</th><th rowspan="1" colspan="1">0</th><th rowspan="1" colspan="1"></th></tr>
                </tfoot>
             </table><div class="dataTables_info" id="example1_info" role="status" aria-live="polite">Showing 0 to 0 of 0 entries</div></div>
            </div>
          </div>
       </div>
    </div>
</section>  

<!-- DataTables -->
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.21/js/jquery.dataTables.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/1.10.21/js/dataTables.bootstrap4.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.bootstrap4.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.print.min.js"></script>
<script type="text/javascript" language="javascript" src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.colVis.min.js"></script>
<!-- page script for Table-->
<script type="text/javascript" class="init">
$(document).ready(function() {
	var table = $('#example1').DataTable( {
		dom: 'Bfrtip',
		lengthChange: true	,
		paging: false,
		buttons: [  'colvis', 'copy', 'excel', 'csv', 'pdf', 'print' ]
	} );

	table.buttons().container()
		.appendTo( '#example_wrapper .col-md-6:eq(0)' );
} );
</script>
</div>


<?php include('./footer.php'); ?>