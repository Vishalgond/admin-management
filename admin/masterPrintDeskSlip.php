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
</script><!-- Main content -->
  <!-- Main content for Table -->

	<section class="">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
          	<form method="post" action="index.php?opt=masterPrintDeskSlip">
          		<table class="table table-bordered table-striped">
          			<tbody>
          				<tr>
	          				<th>Class</th>
	          				<td><select name="class" class="form-control"><option value="14">10th</option><option value="4">1st</option><option value="5">2nd</option><option value="6">3rd</option><option value="7">4th</option><option value="8">5th</option><option value="9">6th</option><option value="10">7th</option><option value="11">8th</option><option value="13">9th</option><option value="2">LKG</option><option value="1" selected="">Nursery</option><option value="3">UKG</option></select></td>
	          				<th>Session</th>
	          				<td><select name="section" class="form-control"><option value="1" selected="">A</option><option value="2">B</option><option value="3">C</option></select></td>
	          			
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
		          	<form method="post" action="include/printDeskSlip.php" target="_blank">
		            <!-- /.box-header -->
		             <div class="box-body">
		             								
							<input type="hidden" name="sessionID" value="3">
							<input type="hidden" name="classID" value="1">
							<input type="hidden" name="sectionID" value="1">
							
							 
							
		             			             	
		             			              
		              <table id="example1" class="table table-bordered table-striped">
		                <thead>
		                <tr><th>Roll No.</th><th>Name</th><th>FatherName</th><th>Select</th></tr>		                </thead>
		                <tbody>
		            	<tr>
								<td>1</td>
								<td>kamlesh kumar</td>
								<td>RAHUL YADAV</td>
								<td><input type="checkbox" checked="" name="studentID[]" value="1"></td></tr>		                </tbody>
		                <tfoot>
		                <tr><th colspan="2" class="text-center"><h3>Total Student : 1</h3></th>
		                	<th colspan="2">
		                		<input type="radio" name="format" value="1" checked="">Format 1 &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;<input type="radio" name="format" value="2">Format 2&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;<input type="radio" name="format" value="3">Format 3 With Photo&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;<input type="radio" name="format" value="4">Format 4 No Detail
		                		
		                		<h3><input type="submit" value="Make Desk Slip" class="btn btn-success"></h3>
		                	</th></tr>
		                </tfoot>
		              </table>
		            </div>
		            </form>
		          </div>
		       </div>
		    </div>
		</section>  
    	    
</div>


<?php include('./footer.php'); ?>