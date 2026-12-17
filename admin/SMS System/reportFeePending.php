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
</script><section class="">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
          	<form method="post">
          		<table class="table table-bordered table-striped">
          			<tbody>
          				<tr>
	          				<th>Select Option</th>
	          					          				<td><select name="session" class="form-control"><option value="1">2022-23</option><option value="2">2023-24</option><option value="3" selected="">2024-25</option><option value="4">2025-26</option></select></td>
	          				<td><select name="class" class="form-control"><option value="14">10th</option><option value="4">1st</option><option value="5">2nd</option><option value="6">3rd</option><option value="7">4th</option><option value="8">5th</option><option value="9">6th</option><option value="10">7th</option><option value="11">8th</option><option value="13">9th</option><option value="2">LKG</option><option value="1" selected="">Nursery</option><option value="3">UKG</option></select></td>
	          				<td><select name="section" class="form-control"><option value="1" selected="">A</option><option value="2">B</option><option value="3">C</option></select></td>
	          				
	          					          				<td style="background: lightblue" colspan="1">
	          					Optional Fee :  
	          					<input type="radio" name="optionalFeeAdd" value="Y" checked=""> Add
	          					<input type="radio" name="optionalFeeAdd" value="N"> Don't Add
	          					
	          				</td>
	          				<td style="background:orange">
	          					
	          					<input type="checkbox" name="addPaid">Add Paid 
	          				</td>
	          			</tr>	
	          			<tr>
	          				<td colspan="4">
	          					<input type="checkbox" name="selectAll" id="selectAll1" onclick="selectMonth()"> Select All
	          															<input type="checkbox" name="months[]" class="checkMonth" value="0"> Balance &nbsp;&nbsp;&nbsp;
																			
																		<input type="checkbox" name="months[]" class="checkMonth" value="1"> Apr &nbsp;&nbsp;&nbsp;
																			
																		<input type="checkbox" name="months[]" class="checkMonth" value="2"> May &nbsp;&nbsp;&nbsp;
																			
																		<input type="checkbox" name="months[]" class="checkMonth" value="3"> Jun &nbsp;&nbsp;&nbsp;
																			
																		<input type="checkbox" name="months[]" class="checkMonth" value="4"> Jul &nbsp;&nbsp;&nbsp;
																			
																		<input type="checkbox" name="months[]" class="checkMonth" value="5"> Aug &nbsp;&nbsp;&nbsp;
																			
																		<input type="checkbox" name="months[]" class="checkMonth" value="6"> Sep &nbsp;&nbsp;&nbsp;
																			
																		<input type="checkbox" name="months[]" class="checkMonth" value="7"> Oct &nbsp;&nbsp;&nbsp;
																			
																		<input type="checkbox" name="months[]" class="checkMonth" value="8"> Nov &nbsp;&nbsp;&nbsp;
																			
																		<input type="checkbox" name="months[]" class="checkMonth" value="9"> Dec &nbsp;&nbsp;&nbsp;
																			
																		<input type="checkbox" name="months[]" class="checkMonth" value="10"> Jan &nbsp;&nbsp;&nbsp;
																			
																		<input type="checkbox" name="months[]" class="checkMonth" value="11"> Feb &nbsp;&nbsp;&nbsp;
																			
																		<input type="checkbox" name="months[]" class="checkMonth" value="12"> Mar &nbsp;&nbsp;&nbsp;
																			
									          					
	          				</td>
	          				<td>
		      					<input type="radio" name="rte" value="all" checked="">All &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		      					<input type="radio" name="rte" value="y">RTE &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		      					<input type="radio" name="rte" value="n">Non RTE &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
		      				</td>
		      				
	          				<td><button type="submit" class="btn btn-primary btn-md form-control">FILTER</button></td>
	          			</tr>
          			</tbody>
          		</table>
          	</form>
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

function selectAll(){
	if($('#selectAll:checkbox:checked').length > 0){
		$('.checksms').attr('checked','checked');
	} else {
		$('.checksms').removeAttr('checked');
	}
}	
function selectMonth(){
    	if($('#selectAll1:checkbox:checked').length > 0){
			$('.checkMonth').attr('checked','checked');
		} else {
			$('.checkMonth').removeAttr('checked');
		}
    }
</script>
</div>


<?php include('./footer.php'); ?>