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
             
              <div class="form-group">
                  <label class="col-sm-2 control-label">Signature title</label>

                  <div class="col-sm-3">
                  <input type="text" name="title" value="(Principal/HOD)">
                  </div>
                  <div class="col-sm-3">
                  	<input type="file" name="photo" multiple="" accept="image/*" placeholder="Select Signature">
                  	
                  </div>
                  <div class="col-sm-4">
                  	<img src="images/1709569545.jpg" style="width:100; height:100">                  </div>
              </div>
              <hr>
                
              </form></div>
              <!-- /.box-body -->
              <div class="box-footer">
                <input type="submit" value="Update Signature" name="updateSignature" class="btn btn-success ">
               
              </div>
              <!-- /.box-footer -->
            
          </div>
          <!-- /.box -->
          
        </div>
        <!--/.col (right) -->
      </section></div>

<?php include('./footer.php'); ?>