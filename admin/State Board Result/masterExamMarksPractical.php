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
    <link rel="stylesheet" type="text/css" href="https://maucomputers.com/SMS/admin/plugins/facebox/facebox.css">
<script language="javascript" src="https://maucomputers.com/SMS/admin/plugins/facebox/facebox.js"></script>
<script language="javascript">
	$(document).ready(function() {
	    $('a[rel*=facebox]').facebox();
	})
</script>   <!-- Main content for Table -->
   
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Exam Mark (with Practical) for Class : </h3> 
              <form method="post" style="display:inline">
              	<select name="class" class=""><option value="14">10th</option><option value="4">1st</option><option value="5">2nd</option><option value="6">3rd</option><option value="7">4th</option><option value="8">5th</option><option value="9">6th</option><option value="10">7th</option><option value="11">8th</option><option value="13">9th</option><option value="2">LKG</option><option value="1" selected="">Nursery</option><option value="3">UKG</option></select>&nbsp;&nbsp;
              	Section : <select name="section" class=""><option value="1" selected="">A</option><option value="2">B</option><option value="3">C</option></select>&nbsp;&nbsp;
              	Exam : <select name="examname" class=""></select>&nbsp;&nbsp;
              	<input type="submit" class="btn btn-xs btn-primary" value="Show Details">
              	              	<select name="result_format" id="result_format" onchange="updateResultFormat()">
              		<option value="1">Format 1</option>
              		<option value="2">Format 2</option>
              		<option value="3">Format 3</option>
              	</select>
              	<select name="set_result_title" id="set_result_title" onchange="updateResultTitle()">

	<option value="latterHead.jpg">Large Format</option>
	
	<option value="latterHead_small.jpg">Small Format</option>
	
	

	
</select> 


<script>
	function updateResultTitle(){
		var result=$("#set_result_title").find(":selected").val();
		$.ajax({
			url:"include/resultBackend.php",
			type:"post",
			data:{action:'set_result_title',value:result},
			success:function(data,status){
				
			}
		});
	}
</script>
              	
              </form>
             
            </div>
            <!-- /.box-header -->
             <div class="box-body">
             <form action="include/printBulkResult.php" method="post" target="_blank">
             	
               &nbsp;&nbsp;
                            	
              	<input type="submit" class="btn btn-warning" value="Print Bulk Result">&nbsp;&nbsp;&nbsp;&nbsp;
              	<a href="include/EmptyGudgetP.php?cl=1&amp;se=1&amp;exna=1&amp;ssid=3" target="_blank" class="btn btn-primary btn-sm">Empty Gudget</a>&nbsp;&nbsp;&nbsp;&nbsp; 
              	<a href="include/FilledGudgetP.php?cl=1&amp;se=1&amp;exna=1&amp;ssid=3" target="_blank" class="btn btn-primary btn-sm">Filled Gudget</a>&nbsp;&nbsp;&nbsp;&nbsp; 
              	<a href="include/EmptyNumberSlip.php?cl=1&amp;se=1&amp;exna=1&amp;ssid=3" target="_blank" class="btn btn-success btn-sm">Number Slip</a><a href="include/EmptyNumberSlipBIG.php?cl=1&amp;se=1&amp;exna=1&amp;ssid=3" target="_blank" class="btn btn-success btn-sm">BIG Number Slip</a> &nbsp;&nbsp;&nbsp;&nbsp;
              	
              	              	<input type="checkbox" id="father" name="father" onchange="updateFatherInGudget()" checked=""> Father in Gudget
                            <small style="color:red">Absent Code : 000 || Medical Leave Code : 0000</small><table id="example1" class="table table-bordered table-striped"> 
              	
               
              
              	
                <thead>
                <tr>
                  <th>Roll</th>
                  <th>Name</th>
                                    
                  <th>
                  	                  		
                  		<a href="include/printMeritListP.php?topperCount=3&amp;session=3&amp;classID=1&amp;sectionID=1&amp;examID=1" class="btn btn-danger btn-xs" target="_blank">Top 3</a>
                  		
                		
                  	                  	
                  </th>
                </tr>
                 
                </thead>
                <tbody>
            	
                	<tr style="color:red"><th colspan="2">Maximum Mark (1st | 2nd)</th>
                		                	<th style="text-align: right">0</th>
                	</tr>
            							<tr>
							<th>1</th>
							<th>
							<a href="include/FBox_AddEditStudentMarkPractical.php?sessionID=3&amp;examID=1&amp;classID=1&amp;sectionID=1&amp;studentID=1&amp;rollNo=1" rel="Facebox" class="btn btn-primary btn-xs">
								kamlesh kumar							</a>	
							</th>
							
						                </tr></tbody>
                
              </table>
              
          	</form>
            </div>
          </div>
       </div>
    </div>
</section>  

<!-- DataTables -->
<script src="bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>

<script>
	function updateResultFormat(){
		var result=$("#result_format").find(":selected").text();
		$.ajax({
			url:"include/resultBackend.php",
			type:"post",
			data:{action:'set_monthly_result_format_state',value:result},
			success:function(data,status){
				
			}
		});
	}
	function updateFatherInGudget(){
		if($("#father").prop('checked') == true){
		    //do something
		    var checked='yes';
		} else {
			var checked='no';	
		}
		$.ajax({
			url:"include/resultBackend.php",
			type:"post",
			data:{action:'father_in_gadget',value:checked},
			success:function(data,status){
				
			}
		});
	}
</script>
</div>



<?php include('./footer.php'); ?>