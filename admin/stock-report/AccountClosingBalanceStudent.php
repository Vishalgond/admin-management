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
<!-- Main content -->
  <!-- Main content for Table -->
	    
        	<section class="content">
	      <div class="row">
	        <div class="col-xs-12">
	          <div class="box">
	            <div class="box-header">
	              <h3 class="box-title">Stock Account : Pending  Payment List (Session : 2024-25) </h3>
	              
	            </div>
	            <!-- /.box-header -->
	             <div class="box-body">
	              <table id="example1" class="table table-bordered table-striped">
	                <thead>
	                	<tr><th>SID</th><th>Student</th><th>Father</th><th>Mob</th><th class="text-right">Balance</th><th class="text-right">Action</th></tr>
	                </thead>
	                <tbody>
	            		                </tbody>
	                <tfoot>
					<tr><th>SID</th><th>Student</th><th>Father</th><th>Mob</th><th class="text-right">0</th><th class="text-right">Action</th></tr>
	                </tfoot>
	              </table>
	            </div>
	          </div>
	       </div>
	    </div>
	</section> 
    	
     

<!-- DataTables -->
<script src="bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<!-- page script for Table-->

</div>

<?php include('./footer.php'); ?>