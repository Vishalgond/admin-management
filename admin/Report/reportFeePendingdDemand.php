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
	          				
	          				
	          					          				<th>
	          					<input type="radio" name="format" value="f1" checked=""> Format 1
	          					<input type="radio" name="format" value="f2"> Format 2
	          					<br><input type="radio" name="format" value="f3"> Demand without Old Balance
	          				</th>
	          				<td><select name="session" class="form-control"><option value="1">2022-23</option><option value="2">2023-24</option><option value="3" selected="">2024-25</option><option value="4">2025-26</option></select></td>
	          				<td><select name="class" class="form-control"><option value="14">10th</option><option value="4">1st</option><option value="5">2nd</option><option value="6">3rd</option><option value="7">4th</option><option value="8">5th</option><option value="9">6th</option><option value="10">7th</option><option value="11">8th</option><option value="13">9th</option><option value="2">LKG</option><option value="1" selected="">Nursery</option><option value="3">UKG</option></select></td>
	          				<td><select name="section" class="form-control"><option value="1" selected="">A</option><option value="2">B</option><option value="3">C</option></select></td>
	          				<td style="background: lightblue" colspan="2">
	          					Optional Fee :  
	          					<input type="radio" name="optionalFeeAdd" value="Y" checked=""> Add
	          					<input type="radio" name="optionalFeeAdd" value="N"> Don't Add
	          					
	          				</td>
	          				
	          			</tr>	
	          			
						<tr>
							<th>Text for Demand Slip</th>
														<td colspan="3"><input type="text" name="demandNoteText" value="Kindly pay the fee before 15th of this month" class="form-control"></td>
						
							<th>Date</th>
							<td><input type="date" name="demandNoteDate" value="2025-02-28" class="form-control">
								<input type="hidden" name="classID" value="1">
								<input type="hidden" name="sectionID" value="1">
								<input type="hidden" name="sessionID" value="3">
								
								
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
		      				
	          				<td><button type="submit" name="filter" class="btn btn-danger btn-md form-control">FILTER</button></td>
	          			</tr>
          			</tbody>
          		</table>
          	</form>
    	  </div>
    	</div>
      </div>
    </section>
    
<script>
function set(){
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

</script></div>


<?php include('./footer.php'); ?>