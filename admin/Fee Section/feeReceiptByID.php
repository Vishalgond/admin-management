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
</script>    <section class="content">
      <div class="row">
        <div class="col-xs-12 col-sm-6">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Show Detail by Student ID</h3>
            </div>
            <!-- /.box-header -->
             <div class="box-body">
              
              <form method="post" action="index.php?opt=feeReceiptByID">
              	<input type="hidden" name="showDetail">
              	Student ID : 
              	<input type="number" name="sid" min="0" max="100000" step="1" value="" required="">
              	&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Session : 
	          					          					<select name="sessionID" class=""><option value="1">2022-23</option><option value="2">2023-24</option><option value="3" selected="">2024-25</option><option value="4">2025-26</option></select> 
	          				
	          				
              	<input type="submit" value="Show Detail" class="btn btn-danger">
              </form>
              
            </div>
          </div>
       </div>
       
       <div class="col-xs-12 col-sm-6">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Fee Receipt by Student ID</h3>
            </div>
            <!-- /.box-header -->
             <div class="box-body" id="ReceiveFee">
              <form method="post" action="index.php">
              	Student ID : <input type="hidden" name="opt" value="boxNewFeeReceipt">
              	<input type="number" name="sid" min="0" max="100000" step="1" value="" required="">
              	&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Session : 
	          					          					<select name="sessionID" class=""><option value="1">2022-23</option><option value="2">2023-24</option><option value="3" selected="">2024-25</option><option value="4">2025-26</option></select> 
	          				
	          				
              	<input type="submit" value="Receive Fee" class="btn btn-success">
              </form>
              
              
            </div>
          </div>
       </div>
       <div class="col-xs-12 col-sm-6">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Show Detail by Registration No</h3>
            </div>
            <!-- /.box-header -->
             <div class="box-body">
              
              <form method="post" action="index.php?opt=feeReceiptByID">
              	<input type="hidden" name="showDetail">
              	Registration : 
              	<input type="text" name="regNo" value="" required="">
              	&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Session : 
	          					          					<select name="sessionID" class=""><option value="1">2022-23</option><option value="2">2023-24</option><option value="3" selected="">2024-25</option><option value="4">2025-26</option></select> 
	          				
	          				
              	<input type="submit" value="Show Detail" class="btn btn-danger">
              </form>
              
            </div>
          </div>
       </div>
       <div class="col-xs-12 col-sm-6">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Fee Receipt by Registration No</h3>
            </div>
            <!-- /.box-header -->
             <div class="box-body" id="ReceiveFee">
              <form method="post" action="index.php">
              	Registration : <input type="hidden" name="opt" value="boxNewFeeReceipt">
              	<input type="text" name="regNo" value="" required="">
              	&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Session : 
	          					          					<select name="sessionID" class=""><option value="1">2022-23</option><option value="2">2023-24</option><option value="3" selected="">2024-25</option><option value="4">2025-26</option></select> 
	          				
	          				
              	<input type="submit" value="Receive Fee" class="btn btn-success">
              </form>
              
              
            </div>
          </div>
       </div>
    </div>
    </section>  

</div>


<?php include('./footer.php'); ?>