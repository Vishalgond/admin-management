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
        <small> Change / Set Default Session</small>
      </h1>
    </section>

    <!-- Main content -->
    <section class="contentpc">
      <div class="row">
		<div class="col-sm-12">
          <!-- Horizontal Form -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Session Change</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form class="form-horizontal" method="post" enctype="multipart/form-data">
              <div class="box-body">
               <div class="form-group">
                  <label for="sessionID" class="col-sm-2 control-label">Set Session : </label>

                  <div class="col-sm-10">
                  	
                   <h2>Session : 2024-25</h2>
                   								<input type="checkbox" value="1" name="item[]" checked=""> Admission Fee <br> 
													<input type="checkbox" value="14" name="item[]" checked=""> Development Fee <br> 
													<input type="checkbox" value="20" name="item[]"> Electricity  <br> 
													<input type="checkbox" value="3" name="item[]"> Exam Fee <br> 
													<input type="checkbox" value="26" name="item[]"> I Card  <br> 
													<input type="checkbox" value="2" name="item[]"> Monthly Fee <br> 
													<input type="checkbox" value="4" name="item[]"> Other Fee <br> 
													<input type="checkbox" value="19" name="item[]"> Smart &amp; computer class <br> 
													<input type="checkbox" value="0" name="item[]"> Transport Fee <br> 
						                   
                  </div>
                </div>
			  </div>
              <!-- /.box-body -->
              <div class="box-footer">
                <input type="submit" value="Set Optional Fee" class="btn btn-success " name="updateOption">
               
              </div>
              <!-- /.box-footer -->
            </form>
          </div>
          <!-- /.box -->
          
        </div>
        <!--/.col (right) -->
      </div>
      <!-- /.row -->
    </section></div>


<?php include('./footer.php'); ?>