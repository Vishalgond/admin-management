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

<section class="">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
          	<form method="post">
          		<table class="table table-bordered table-striped">
          			<tbody>
          				<tr>
	          				<th>Select Ledger</th>
	          				<td><input type="text" maxlength="50" name="studentID" id="studentID" placeholder="Student ID" class="form-control" required="" min="1" value=""></td>
	          				<th class="text-right">Start Date</th>
	          				<td><div class="input-group date">
				                  <div class="input-group-addon">
				                    <i class="fa fa-calendar"></i>
				                  </div>
				                  <input required="" class="form-control datepicker-example" type="date" value="2024-04-01" id="fromDate" name="fromDate">
				                </div>
							</td>
	          				<th>End Date</th>
	          				<td><div class="input-group date">
	          					<div class="input-group-addon">
				                    <i class="fa fa-calendar"></i>
				                  </div>
				                  <input required="" class="form-control datepicker-example" type="date" value="2025-03-31" id="toDate" name="toDate">
				                </div>
	          				</td>
	          				<td><input type="submit" name="submit" id="submit-button" class="form-control btn btn-danger" value="Show" style="display:none"> </td>
	          			</tr>
	          			<tr>
							<td id="studentDetail" colspan="5">Please Fill Student ID</td>
							<td colspan="2"><input type="checkbox" name="cashBill"> Add Cash Paid Invoices</td>
						</tr>	
          			</tbody>
          		</table>
          	</form>
    	  </div>
    	</div>
      </div>
    </section>
<script src="include/stockvouchers.js"></script>
<script>
	
	$("#studentID").change(function(){
		
		var sid=$('#studentID').val();
		$.ajax({
			url:"include/voucherBackend.php",
			type:"post",
			data:{searchStudent:sid},
			success:function(data,status){
				if(data.includes("Warning")){
					$('#studentDetail').html("Error, Invalid Student ID.. Check and input the correct ID");
					$('#studentDetail').css("background-color", "#f2a6a6");
					$('#submit-button').css("display","none");
				} else {
					$('#studentDetail').html(data);	
					$('#studentDetail').css("background-color", "#a6f2cb");
					$('#submit-button').css("display","block");
				}
				
			}
			});
		
	});
	$(document).ready(function(){
		
		var sid=$('#studentID').val();
		if(sid>0){
			
			$.ajax({
				url:"include/voucherBackend.php",
				type:"post",
				data:{searchStudent:sid},
				success:function(data,status){
					if(data.includes("Warning")){
						$('#studentDetail').html("Error, Invalid Student ID.. Check and input the correct ID");
						$('#studentDetail').css("background-color", "#f2a6a6");
						$('#submit-button').css("display","none");
					} else {
						$('#studentDetail').html(data);	
						$('#studentDetail').css("background-color", "#a6f2cb");
						$('#submit-button').css("display","block");
					}
					
				}
				});
			}
	});
	
</script>
</div>

<?php include('./footer.php'); ?>