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
        Set / Edit Periodic Exam
        <small> Add Exam for Periodic Result in Proper Format</small>
      </h1>
    </section>

    <!-- Main content -->
    <section class="contentpc">
      <div class="row">
		<div class="col-sm-12">
          <!-- Horizontal Form -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Set / Edit Periodic Exam</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
                       
            <form class="form-horizontal" method="post" enctype="multipart/form-data">
              <div class="box-body">
                <div class="form-group">
                  <label for="NOticeBOard" class="col-sm-2 control-label">Periodic 1 Exam</label>

                  <div class="col-sm-10">
                  	                  </div>
                </div>
                <hr>
                <div class="form-group">
                  <label for="NOticeBOard" class="col-sm-2 control-label">Term 1 Exam</label>

                  <div class="col-sm-10">
                  	                  </div>
                </div>
                <hr>
                <div class="form-group">
                  <label for="NOticeBOard" class="col-sm-2 control-label">Periodic 2 Exam</label>

                  <div class="col-sm-10">
                  	                  </div>
                </div>
                <div class="form-group">
                  <label for="NOticeBOard" class="col-sm-2 control-label">Term 2 Exam</label>

                  <div class="col-sm-10">
                  	                  </div>
                </div>
                <hr>
				<input type="hidden" name="totalCount" value="0">
				
				
				
                
              </div>
              <!-- /.box-body -->
              <div class="box-footer">
                <input type="submit" value="Update Periodic Exam Sequence" class="btn btn-success ">
               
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