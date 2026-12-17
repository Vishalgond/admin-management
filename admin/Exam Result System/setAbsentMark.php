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
        Set Absent Mark
        <small> Change / Set Absent Marka for Result</small>
      </h1>
    </section>

    <!-- Main content -->
    <section class="contentpc">
      <div class="row">
		<div class="col-sm-12">
          <!-- Horizontal Form -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Set / Change Absent Marka / Text for Result</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form class="form-horizontal" method="post" enctype="multipart/form-data">
              <div class="box-body">
               <div class="form-group">
                  <label for="sessionID" class="col-sm-4 control-label">Default Absent Text for Result : </label>

                  <div class="col-sm-8">
                   
                   	                   	<input type="text" maxlength="5" required="" name="absMarka" value="Ab.">
                   	
                   
                  </div>
                </div>
				
				
				
				
                
              </div>
              <!-- /.box-body -->
              <div class="box-footer">
              	<input type="checkbox" required=""> Confirm... I Want to change Absent Text/Marka in all result
                <input type="submit" value="Change Current Session" class="btn btn-success ">
               
              </div>
              <!-- /.box-footer -->
            </form>
            <h2 style="color:green">In all result <span style="color:red">Ab.</span> will replace <span style="color:red">000</span> to show student absent <br>
            	सभी रिजल्ट मे ऐब्सेन्ट के लिए <span style="color:red">000</span> दीजिए जिसको कंप्युटर <span style="color:red">Ab.</span> से अपने आप बदल लेगा 
            </h2>
          </div>
          <!-- /.box -->
          
        </div>
        <!--/.col (right) -->
      </div>
      <!-- /.row -->
    </section>
		
	</div>

<?php include('./footer.php'); ?>