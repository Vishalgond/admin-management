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
</script><br>
<b>Warning</b>:  Undefined variable $updateCount in <b>/home3/ggsicc/montessorischool.org.in/admin/include/masterTransportSession.php</b> on line <b>44</b><br>
<div class="alert alert-danger alert-dismissible fade in" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">×</span>
                </button>
                No Action Taken
              </div>	<form method="post">
  		<table class="table table-bordered table-striped">
  			<tbody>
  				<tr>
      				<th>Session</th>
      				      				<td><select name="sessionID" class="form-control"><option value="1">2022-23</option><option value="2">2023-24</option><option value="3" selected="">2024-25</option><option value="4">2025-26</option></select></td>
      				<td><button type="submit" class="btn btn-primary btn-md" name="filter">FILTER</button></td>
      			</tr>	
  			</tbody>
  		</table>
  	</form>
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">
              	Set Transport Fee for Single Session
              	</h3>
            </div>
            <!-- /.box-header -->
             <div class="box-body">
             	             <form method="post">
             	<input type="hidden" name="sessionID" value="3">
             	<input type="checkbox" required="" name="update_transport_session"> Confirm.... Update Transport value for 2024-25             	<input type="submit" class="btn btn-danger" value="Update Transpot Amount for Session 2024-25">
              <div id="example1_wrapper" class="dataTables_wrapper dt-bootstrap4"><div class="dt-buttons btn-group flex-wrap">               <div class="btn-group"><button class="btn btn-secondary buttons-collection dropdown-toggle buttons-colvis" tabindex="0" aria-controls="example1" type="button" aria-haspopup="true" aria-expanded="false"><span>Column visibility</span></button></div> <button class="btn btn-secondary buttons-copy buttons-html5" tabindex="0" aria-controls="example1" type="button"><span>Copy</span></button> <button class="btn btn-secondary buttons-excel buttons-html5" tabindex="0" aria-controls="example1" type="button"><span>Excel</span></button> <button class="btn btn-secondary buttons-csv buttons-html5" tabindex="0" aria-controls="example1" type="button"><span>CSV</span></button> <button class="btn btn-secondary buttons-pdf buttons-html5" tabindex="0" aria-controls="example1" type="button"><span>PDF</span></button> <button class="btn btn-secondary buttons-print" tabindex="0" aria-controls="example1" type="button"><span>Print</span></button> </div><div id="example1_filter" class="dataTables_filter"><label>Search:<input type="search" class="form-control form-control-sm" placeholder="" aria-controls="example1"></label></div><table id="example1" class="table table-bordered table-striped dataTable" role="grid" aria-describedby="example1_info">
                <thead>
                <tr role="row"><th class="sorting_asc" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Sr.: activate to sort column descending" style="width: 16.3281px;">Sr.</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Location: activate to sort column ascending" style="width: 114.703px;">Location</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Distance: activate to sort column ascending" style="width: 52.5469px;">Distance</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Common Charge: activate to sort column ascending" style="width: 97.7969px;">Common Charge</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Charge for 2024-25: activate to sort column ascending" style="width: 149.625px;">Charge for 2024-25</th></tr>                </thead>
                <tbody>
            	                <tr role="row" class="odd">
						<td class="sorting_1">1</td>
						<td>00_No Transport Service</td>
						<td>0</td>
						<td>0</td><td style="background:orange"><input type="number" name="amount[1]" step="1" min="0" placeholder="No Value" class="form-control"></td></tr></tbody>
                <tfoot>
                <tr><th rowspan="1" colspan="1">Sr.</th><th rowspan="1" colspan="1">Location</th><th rowspan="1" colspan="1">Distance</th><th rowspan="1" colspan="1">Common Charge</th><th rowspan="1" colspan="1">Charge for 2024-25</th></tr>                
                </tfoot>
              </table><div class="dataTables_info" id="example1_info" role="status" aria-live="polite">Showing 1 to 1 of 1 entries</div></div>
              </form>
            </div>
          </div>
       </div>
    </div>
    <!-- DataTables -->
<!-- page script for Table-->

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
</section>  

</div>

<?php include('./footer.php'); ?>