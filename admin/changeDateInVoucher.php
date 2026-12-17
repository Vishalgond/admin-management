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
	<section class="content-header">
      <h1>
        Set Default Session
        <small> Change Date in Voucher Entry</small>
      </h1>
    </section>

    <!-- Main content -->
    <section class="contentpc">
      <div class="row">
		<div class="col-sm-12">
          <!-- Horizontal Form -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Allow Date Change in Voucher Entry</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form class="form-horizontal" method="post" enctype="multipart/form-data">
              <div class="box-body">
               <div class="form-group">
                  <label for="sessionID" class="col-sm-2 control-label">Allow Date Change : </label>

                  <div class="col-sm-10">
                   
                   	                   	<input type="radio" name="dateChangeRadio" value="N" checked=""> Not Allow &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;
                    <input type="radio" name="dateChangeRadio" value="Y"> Allow Date Change
                    
                  </div>
                </div>
				
				
				
				
                
              </div>
              <!-- /.box-body -->
              <div class="box-footer">
                <input type="submit" value="Update Voucher Date Option" class="btn btn-warning" name="updateVoucherOption">
               
              </div>
              <!-- /.box-footer -->
            </form>
          </div>
          <!-- /.box -->
          
        </div>
        <!--/.col (right) -->
      </div>
      <!-- /.row -->
    </section>
		
	</div>


<?php include('./footer.php'); ?>