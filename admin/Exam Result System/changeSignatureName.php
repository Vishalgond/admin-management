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
    <section class="contentpc">
      <div class="row">
		<div class="col-sm-12">
          <!-- Horizontal Form -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Change Signature Title</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form class="form-horizontal" method="post" enctype="multipart/form-data">
              <div class="box-body">
              <div class="form-group">
                  <label class="col-sm-2 control-label">Signature 1 title</label>

                  <div class="col-sm-4">
                  <input type="text" name="title1" value="(Class Teacher)">
                  </div>
              </div>
              <hr>
              <div class="form-group">
                  <label class="col-sm-2 control-label">Signature 2 title</label>

                  <div class="col-sm-3">
                  <input type="text" name="title2" value="(Manager)">
                  </div>
                  <div class="col-sm-3">
                  	<input type="file" name="photo2" multiple="" accept="image/*" placeholder="Select 3rd Signature">
                  	
                  </div>
                  <div class="col-sm-4">
                  	                  </div>
              </div>
              <hr>
              <div class="form-group">
                  <label class="col-sm-2 control-label">Signature 3 Title <br>This will print on Result</label>

                  <div class="col-sm-3">
                  <input type="text" name="title3" value="(Principal)">
                  </div>
                  <div class="col-sm-3">
                 	 <input type="file" name="photo3" multiple="" accept="image/*" placeholder="Select 3rd Signature">
                 	 
                  </div>
                  <div class="col-sm-4">
                                   	 </div>
              </div>
				
				<hr>
				
				
                
              </div>
              <!-- /.box-body -->
              <div class="box-footer">
                <input type="submit" value="Update Notice Board" name="updateSignature" class="btn btn-success ">
               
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
		
	
<script>
					
	CKEDITOR.replace("noticeBoard");
</script>
				</div>


<?php include('./footer.php'); ?>