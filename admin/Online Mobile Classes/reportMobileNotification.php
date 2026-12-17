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
</script><link rel="stylesheet" type="text/css" href="https://maucomputers.com/SMS/admin/plugins/facebox/facebox.css">
<script language="javascript" src="https://maucomputers.com/SMS/admin/plugins/facebox/facebox.js"></script>
<script language="javascript">
	$(document).ready(function() {
	    $('a[rel*=facebox]').facebox();
	})
</script>

<!-- Main content -->
  <!-- Main content for Table -->

	<section class="">
      <div class="row">
        <div class="col-xs-12">
        	 
          <div class="box">
          	<form method="post">
          		<table class="table table-bordered table-striped">
          			<tbody>
          				<tr>
	          				<th>Session</th>
	          					          				<td><select name="session" class="form-control"><option value="1">2022-23</option><option value="2">2023-24</option><option value="3" selected="">2024-25</option><option value="4">2025-26</option></select></td>
	          				<th>Class</th>
	          				<td><select name="class" class="form-control"><option value="All">All</option><option value="14">10th</option><option value="4">1st</option><option value="5">2nd</option><option value="6">3rd</option><option value="7">4th</option><option value="8">5th</option><option value="9">6th</option><option value="10">7th</option><option value="11">8th</option><option value="13">9th</option><option value="2">LKG</option><option value="1" selected="">Nursery</option><option value="3">UKG</option></select></td>
	          				<th>Section</th>
	          				<td><select name="section" class="form-control"><option value="All">All</option><option value="1" selected="">A</option><option value="2">B</option><option value="3">C</option></select></td>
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
		            <!-- /.box-header -->
		           <a href="index.php?opt=sendMobileNotification" class="btn btn-success btn-xs">Send New Mobile App Message</a>
		             <div class="box-body">
		             			              <table id="example1" class="table table-bordered table-striped">
		                <thead>
		                <tr><th>ID</th><th>Date</th><th>Message</th><th>Student</th><th>Class</th><th>Section</th></tr>		                </thead>
		                <tbody>
		            			            
		                </tbody>
		                <tfoot>
		                <tr><th>ID</th><th>Date</th><th>Message</th><th>Student</th><th>Class</th><th>Section</th></tr>		                
		                </tfoot>
		              </table>
		              
		              
		            </div>
		          </div>
		       </div>
		    </div>
		</section> 
		
<script>
	function updateCheckCount(){
		var checked=$('input[name="number[]"]:checked').length;
		var notchecked=$('input[name="number[]"]:not(":checked")').length;
		$("#totalSelectedStudent").val(checked);
		$("#notSelectedStudent").val(notchecked);
	}
	
    $('#ckbCheckAll').click(function(e){
    	if($('#ckbCheckAll').is(':checked')){
    	$('input[type=checkbox]').prop('checked', true);
	    } else {
	    	$('input[type=checkbox]').prop('checked', false);
	    }	
	    updateCheckCount()
    });
	$(document).ready(function(){
		updateCheckCount()
	});
	$('input[name="number[]"]').click(function () {
		updateCheckCount()
	});
	
</script>    

<!-- DataTables -->
</div>

<?php include('./footer.php'); ?>