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
        Set / Edit Periodic Result Title
        <small> Set Periodic Result Title</small>
      </h1>
    </section>

    <!-- Main content -->
    <section class="contentpc">
      <div class="row">
		<div class="col-sm-12">
          <!-- Horizontal Form -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Set Periodic Result Title</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            
           
            <form class="form-horizontal" method="post" enctype="multipart/form-data">
              <div class="box-body">
                <div class="form-group">
                                    <label class="col-sm-2 control-label">Periodic 1 Title</label>

                  <div class="col-sm-10">
                  	<input type="text" name="Periodic1Title" value="Periodic Test 1" placeholder="Text for Periodic 1" class="form-control" required="">
                  </div>
                  <label class="col-sm-2 control-label">Periodic 2 Title</label>

                  <div class="col-sm-10">
                  	<input type="text" name="Periodic2Title" value="Periodic Test 2" placeholder="Text for Periodic 2" class="form-control" required="">
                  </div>
                  <label class="col-sm-2 control-label">Total Mark 1 Title</label>

                  <div class="col-sm-10">
                  	<input type="text" name="Mart1Title" value="Total (100)" placeholder="Text for Periodic 1 Total Mark" class="form-control" required="">
                  </div>
                  <label class="col-sm-2 control-label">Total Mark 2 Title</label>

                  <div class="col-sm-10">
                  	<input type="text" name="Mart2Title" value="Total (100)" placeholder="Text for Periodic 2 Total Mark" class="form-control" required="">
                  </div>

                  <label class="col-sm-2 control-label">Term1 Title</label>

                  <div class="col-sm-10">
                  	<input type="text" name="Term1Title" value="T1" placeholder="Text for Term 1 Title" class="form-control" required="">
                  </div>

                  <label class="col-sm-2 control-label">Term2 Title</label>

                  <div class="col-sm-10">
                  	<input type="text" name="Term2Title" value="T2" placeholder="Text for Term 2 Title" class="form-control" required="">
                  </div>
                  <label class="col-sm-2 control-label">Term1 Total</label>

                  <div class="col-sm-10">
                  	<input type="text" name="Term1Total" value="TT1" placeholder="Text for Term 1 Total Mark" class="form-control" required="">
                  </div>

                  <label class="col-sm-2 control-label">Term2 Total</label>

                  <div class="col-sm-10">
                  	<input type="text" name="Term2Total" value="TT2" placeholder="Text for Term 2 Total Mark" class="form-control" required="">
                  </div>
                  
                  </div>
                
                
              </div>
              <!-- /.box-body -->
              <div class="box-footer">
                <input type="submit" value="Update Periodic Exam Result Title" name="updateTitle" class="btn btn-success ">
               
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