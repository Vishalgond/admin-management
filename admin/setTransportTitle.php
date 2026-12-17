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
        Change Transport Fee Name on Printing
       
      </h1>
    </section>

    <!-- Main content -->
    <section class="contentpc">
      <div class="row">
		<div class="col-sm-12">
          <!-- Horizontal Form -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Set Transport Fee Printing Title</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form class="form-horizontal" method="post" enctype="multipart/form-data">
              <div class="box-body">
                <div class="form-group">
                  <label for="NoticeBOard" class="col-sm-2 control-label">Printing Title</label>

                  <div class="col-sm-10">
                   <input type="text" name="title1" required="" size="100" value="Transport Fee">
                  </div>
                </div>
               
              <!-- /.box-body -->
              <div class="box-footer">
                <input type="submit" value="Update" name="updateTitle" class="btn btn-success ">
               
              </div>
              <!-- /.box-footer -->
            
          </div></form>
          <!-- /.box -->
          
        </div>
        <!--/.col (right) -->
      </div>
      <!-- /.row -->
    </div></section>
		</div>

<?php include('./footer.php'); ?>