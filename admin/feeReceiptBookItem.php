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
          					<th colspan="2">Session :
	          						          					 <select name="sessionID" class=""><option value="All">All</option><option value="1">2022-23</option><option value="2">2023-24</option><option value="3">2024-25</option><option value="4">2025-26</option></select>	          				</th>
	          				<th colspan="2">Class :
	          					<select name="classID" class=""><option value="All">All</option><option value="14">10th</option><option value="4">1st</option><option value="5">2nd</option><option value="6">3rd</option><option value="7">4th</option><option value="8">5th</option><option value="9">6th</option><option value="10">7th</option><option value="11">8th</option><option value="13">9th</option><option value="2">LKG</option><option value="1">Nursery</option><option value="3">UKG</option></select>	          					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Section :
	          					<select name="sectionID" class=""><option value="All">All</option><option value="1">A</option><option value="2">B</option><option value="3">C</option></select>	      					</th>
	      					<th colspan="2">
	      							      						<input type="radio" name="checkDiscount" value="All" checked="">All&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	      						<input type="radio" name="checkDiscount" value="With">With Discount&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
	      						<input type="radio" name="checkDiscount" value="Without">Without Discount
	      						
	      					</th>
	      					
	      						 
          				</tr>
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
	          				<td><button type="submit" name="filter" class="btn btn-primary btn-md">FILTER</button></td>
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
              <h3 class="box-title">Fee Receipt Book 
              &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                              	<input type="checkbox" name="simple_format" id="simple_format" onchange="update_format()">Simple Format
              	 ||  
              	 Small Receipt Title 
              	 <select name="set_fee_small_title" id="set_fee_small_title" onchange="set_fee_small_title1()">

	<option value="latterHead.jpg">Large Format</option>
	
	<option value="latterHead_small.jpg">Small Format</option>
	
	

	
</select> 


<script>
	function set_fee_small_title(){
		
	}
	function set_fee_small_title1(){
	
		var result=$("#set_fee_small_title").find(":selected").val();
		$.ajax({
			url:"include/resultBackend.php",
			type:"post",
			data:{action:'set_fee_small_title',value:result},
			success:function(data,status){
			
			}
		});
		}
</script>
				 ||  
              	 Big Receipt Title 
              	 <select name="set_fee_big_title" id="set_fee_big_title" onchange="set_fee_big_title()">

	<option value="latterHead.jpg">Large Format</option>
	
	<option value="latterHead_small.jpg">Small Format</option>
	
	

	
</select> 


<script>
	function set_fee_big_title(){
	
		var result=$("#set_fee_big_title").find(":selected").val();
		$.ajax({
			url:"include/resultBackend.php",
			type:"post",
			data:{action:'set_fee_big_title',value:result},
			success:function(data,status){
			
			}
			});
		}
</script>
              	 
              	</h3>
              	
            </div>
            <!-- /.box-header -->
             <div class="box-body">
                            <div id="example1_wrapper" class="dataTables_wrapper dt-bootstrap4"><div class="dt-buttons btn-group flex-wrap">               <div class="btn-group"><button class="btn btn-secondary buttons-collection dropdown-toggle buttons-colvis" tabindex="0" aria-controls="example1" type="button" aria-haspopup="true" aria-expanded="false"><span>Column visibility</span></button></div> <button class="btn btn-secondary buttons-copy buttons-html5" tabindex="0" aria-controls="example1" type="button"><span>Copy</span></button> <button class="btn btn-secondary buttons-excel buttons-html5" tabindex="0" aria-controls="example1" type="button"><span>Excel</span></button> <button class="btn btn-secondary buttons-csv buttons-html5" tabindex="0" aria-controls="example1" type="button"><span>CSV</span></button> <button class="btn btn-secondary buttons-pdf buttons-html5" tabindex="0" aria-controls="example1" type="button"><span>PDF</span></button> <button class="btn btn-secondary buttons-print" tabindex="0" aria-controls="example1" type="button"><span>Print</span></button> </div><div id="example1_filter" class="dataTables_filter"><label>Search:<input type="search" class="form-control form-control-sm" placeholder="" aria-controls="example1"></label></div><table id="example1" class="table table-bordered table-striped dataTable" role="grid" aria-describedby="example1_info">
                <thead>
                	<tr role="row"><th class="sorting_asc" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-sort="ascending" aria-label="No: activate to sort column descending" style="width: 17.0938px;">No</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Old Bal.: activate to sort column ascending" style="width: 24.0625px;">Old Bal.</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Total Fee: activate to sort column ascending" style="width: 30.5938px;">Total Fee</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Discount: activate to sort column ascending" style="width: 54.2031px;">Discount</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Paid: activate to sort column ascending" style="width: 27.1406px;">Paid</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Balance: activate to sort column ascending" style="width: 48.6406px;">Balance</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="_Print_: activate to sort column ascending" style="width: 45.1562px;">_Print_</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Date: activate to sort column ascending" style="width: 28.3906px;">Date</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Mode: activate to sort column ascending" style="width: 33.7188px;">Mode</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="ID: activate to sort column ascending" style="width: 13.1094px;">ID</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Name: activate to sort column ascending" style="width: 35.9531px;">Name</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Father: activate to sort column ascending" style="width: 40.125px;">Father</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Class: activate to sort column ascending" style="width: 31.9375px;">Class</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Sec.: activate to sort column ascending" style="width: 25.7812px;">Sec.</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Month: activate to sort column ascending" style="width: 39.8125px;">Month</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Operator: activate to sort column ascending" style="width: 55.6094px;">Operator</th></tr>                </thead>
                <tbody>
            	                <tr class="odd"><td valign="top" colspan="16" class="dataTables_empty">No data available in table</td></tr></tbody>
                <tfoot>
                	 <tr><th colspan="2" rowspan="1">Total Fee</th><th colspan="2" style="background: yellow; text-align: center" rowspan="1">0</th><th style="background: #acec9c; text-align: center" rowspan="1" colspan="1">0</th><th style="background: #ecc89c; text-align: center" rowspan="1" colspan="1">0</th><th rowspan="1" colspan="1"></th><th rowspan="1" colspan="1"></th><th rowspan="1" colspan="1"></th><th rowspan="1" colspan="1"></th><th rowspan="1" colspan="1"></th><th rowspan="1" colspan="1"></th><th rowspan="1" colspan="1"></th><th rowspan="1" colspan="1"></th><th rowspan="1" colspan="1"></th></tr>                 	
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
<script>
	function update_format(){
		if($("#simple_format").prop('checked') == true){
	    	var simple_format='yes';
		} else {
			var simple_format='no';
		}
		
		$.ajax({
			url:"include/reportBackend.php",
			type:"post",
			data:{action:'set_report_format',value:simple_format},
			success:function(data,status){
			}
		});
	}
</script></div>

<?php include('./footer.php'); ?>