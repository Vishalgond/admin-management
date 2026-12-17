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
	    <section class="">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
          	<form method="post">
          		<table class="table table-bordered table-striped">
          			<tbody>
          				<tr>
	          				<th>Select Ledger</th>
	          				<td><select name="ledger" class="form-control"><option value="-2">Additional Fee</option><option value="1">Admission Fee</option><option value="13">Bank 1 A/c</option><option value="12">Bank A/c</option><option value="15">Capital A/c</option><option value="11" selected="">Cash </option><option value="-3">Concession in Fee</option><option value="-111">Credit Sales</option><option value="14">Development Fee</option><option value="18">Donation</option><option value="20">Electricity </option><option value="3">Exam Fee</option><option value="-1">Fee Balance</option><option value="26">I Card </option><option value="2">Monthly Fee</option><option value="16">Office Exp.</option><option value="4">Other Fee</option><option value="-101">Purchase</option><option value="-103">Purchase Return</option><option value="-4">Salery</option><option value="-102">Sales</option><option value="-104">Sales Return</option><option value="10">School Building</option><option value="19">Smart &amp; computer class</option><option value="17">Stationery</option><option value="0">Transport Fee</option></select></td>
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
	              <h3 class="box-title">Ledger Book of Cash &nbsp; &nbsp; &nbsp;  Period : 28 Feb 2025 - 28 Feb 2025</h3>
	            </div>
	            <!-- /.box-header -->
	             <div class="box-body">
	              <table id="example1" class="table table-bordered table-striped">
	                <thead>
	                	<tr><th>Date</th><th>Particulars</th><th>Vch Type</th><th>Vch No.</th><th class="text-right">Debit</th><th class="text-right">Credit</th></tr>
	                </thead>
	                <tbody>
	            		                </tbody>
	                <tfoot>
	               	<tr><th></th><th>Total</th><th></th><th></th><th class="text-right">0</th><th class="text-right">0</th></tr>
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