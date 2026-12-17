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
</script>
	<form method="post">
  		<table class="table table-bordered table-striped">
  			<tbody>
  				<tr>
      				<th>Session</th>
      				      				<td><select name="session" class="form-control"><option value="1">2022-23</option><option value="2">2023-24</option><option value="3" selected="">2024-25</option><option value="4">2025-26</option></select></td>
      				<th>Class</th>
      				<td><select name="class" class="form-control"><option value="All">All</option><option value="14">10th</option><option value="4">1st</option><option value="5">2nd</option><option value="6">3rd</option><option value="7">4th</option><option value="8">5th</option><option value="9">6th</option><option value="10">7th</option><option value="11">8th</option><option value="13">9th</option><option value="2">LKG</option><option value="1">Nursery</option><option value="3">UKG</option></select></td>
      				<th>Section</th>
      				<td><select name="section" class="form-control"><option value="All">All</option><option value="1">A</option><option value="2">B</option><option value="3">C</option></select></td>
      			</tr>	
      			<tr>
      				<th>Gender</th>
      				<td><input type="radio" name="gender" value="All" checked="">Both <input type="radio" name="gender" value="M">Boy <input type="radio" name="gender" value="F">Girl </td>
      				<th>Religion</th>
      				<td><select name="religion" class="form-control"><option value="All">All</option><option value="4">Christian</option><option value="1">Hindu</option><option value="5">Jain</option><option value="2">Muslim</option><option value="6">Parasi</option><option value="3">Sikh</option></select></td>
      				<th>Category</th>
      				<td><select name="category" class="form-control"><option value="All">All</option><option value="1">General</option><option value="4">OBC</option><option value="7">Ph.D</option><option value="2">Sc</option><option value="3">ST </option></select></td>
      				
      			</tr>
      			<tr>
      				<th>RTE Check</th>
      				<td>
      					<input type="radio" name="rte" value="All" checked="">All &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      					<input type="radio" name="rte" value="y">RTE &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      					<input type="radio" name="rte" value="n">Non RTE 
      				</td>
      				<th>Transport</th>
      				<td>
      					<input type="radio" name="transport" value="All" checked="">All &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      					<input type="radio" name="transport" value="y">With Transport &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      					<input type="radio" name="transport" value="n">No Transport 
      				</td>
      				<th>House</th>
      				<td><select name="house" class="form-control"><option value="All">All</option><option value="1">---</option></select></td>
      				
      			</tr>
      			<tr>
      				<th>Photo</th>
      				<td>
      					<input type="radio" name="photo" value="All" checked="">All &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      					<input type="radio" name="photo" value="y">With Photo &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
      					<input type="radio" name="photo" value="n">Without Photo
      				</td>
      				<th></th>
      				<td>
      					
      				</td>
      				<td colspan="2"><button type="submit" class="form-control btn btn-primary btn-md" name="filter">FILTER</button></td>
      			</tr>
  			</tbody>
  		</table>
  	</form>
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Student Register</h3>
            </div>
            <!-- /.box-header -->
             <div class="box-body">
             	<h2>Select Filter Parameter &amp; press filter</h2>            </div>
          </div>
       </div>
    </div>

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