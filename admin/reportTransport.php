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
	          				<th>Transport Location</th>
	          				<td><select name="transport" class="form-control"><option value="1">00_No Transport Service</option></select></td>
	          				
	          			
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
	              <h3 class="box-title">Transport Location Report (Session 2024-25)
	              	
	              	
	              	</h3>
	            </div>
	            <!-- /.box-header -->
	             <div class="box-body">
	             		              <table id="example1" class="table table-bordered table-striped">
	                <thead>
	                <tr><th>Name</th><th>Father Name</th><th>Class</th><th>Section</th>	                </tr></thead>
	                <tbody>
	            						</tbody>
	                <tfoot>
	                <tr>
	                	<th colspan="5" class="text-center">Total 0 students </th>
	                </tr>
	                
	                </tfoot>
	              </table>
	            </div>
	          </div>
	       </div>
	    </div>
	</section>  
</div>


<?php include('./footer.php'); ?>