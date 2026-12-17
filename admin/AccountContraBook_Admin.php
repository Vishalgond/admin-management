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
  <!-- Main content for Table -->
	<link rel="stylesheet" type="text/css" href="https://maucomputers.com/SMS/admin/plugins/facebox/facebox.css">
<script language="javascript" src="https://maucomputers.com/SMS/admin/plugins/facebox/facebox.js"></script>
<script language="javascript">
	$(document).ready(function() {
	    $('a[rel*=facebox]').facebox();
	})
</script>    <section class="">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
          	<form method="post">
          		<table class="table table-bordered table-striped">
          			<tbody>
          				<tr>
          					<th class="text-right">Start Date</th>
	          				<td><div class="input-group date">
				                  <div class="input-group-addon">
				                    <i class="fa fa-calendar"></i>
				                  </div>
				                  <input required="" class="form-control datepicker-example" type="date" value="2025-02-28" name="fromDate">
				                </div>
							</td>
	          				<th>End Date</th>
	          				<td><div class="input-group date">
	          					<div class="input-group-addon">
				                    <i class="fa fa-calendar"></i>
				                  </div>
				                  <input required="" class="form-control datepicker-example" type="date" value="2025-02-28" name="toDate">
				                </div>
	          				</td>
	          				<td><button type="submit" class="btn btn-primary btn-md">Show</button></td>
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
	              <h3 class="box-title">Day Book for the  Period : 28 Feb 2025 - 28 Feb 2025 
	              	
	            </h3></div>
	            <!-- /.box-header -->
	             <div class="box-body">
	              <table id="example1" class="table table-bordered table-striped">
	                <thead>
	                	<tr><th>Date</th>
	                	<th>Voucher Number</th>
	                	<th>Debit</th>
	                	<th>Credit</th>
	                	<th>Amount</th>
	                	</tr>
	                	
	                </thead>
	                <tbody>
	            		                </tbody>
	                <tfoot>
	               	<tr><td></td><th>Total</th>
	               	<td></td><td></td><th>0</th></tr>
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