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

<script src="https://cdn.ckeditor.com/4.10.1/standard/ckeditor.js"></script>
	<section class="content-header">
      <h1>
        Board Exam Type Title
        <small> Edit Board Exam Type Title</small>
      </h1>
    </section>

    <!-- Main content -->
    <section class="contentpc">
      <div class="row">
		<div class="col-sm-12">
          <!-- Horizontal Form -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Kindly give Exam Type in shortest name possible</h3>
              
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form class="form-horizontal" method="post" enctype="multipart/form-data">
              <div class="box-body">
                <div class="form-group">
                  <label for="NoticeBOard" class="col-sm-2 control-label">Title 1</label>

                  <div class="col-sm-10">
                   <input type="text" name="title1" required="" size="10" value="1st">
                  </div>
                </div>
                <div class="form-group">
                  <label for="NoticeBOard" class="col-sm-2 control-label">Title 2</label>

                  <div class="col-sm-10">
                   <input type="text" name="title2" required="" size="10" value="2nd">
                  </div>
                </div>
              </div>
              <!-- /.box-body -->
              <div class="box-footer">
                <input type="submit" value="Update" class="btn btn-success ">
               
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
					
	CKEDITOR.replace("textContent");
</script>
				</div>


<?php include('./footer.php'); ?>