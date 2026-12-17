<?php include './header.php'; ?>

<div class="content-wrapper" style="min-height: 1704.44px;">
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
</script><!-- Main content -->
  <!-- Main content for Table -->
	    <section class="">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
          	<form method="post">
          		<h3>WhatsApp Manager</h3>
          	</form>
    	  </div>
    	</div>
      </div>
    </section>
    
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
            </div>
            <!-- /.box-header -->
             <div class="box-body">
              <form method="post">
							<input type="text" name="newToken" maxlength="15" required="">
							<input type="submit" name="makeNewToken" class="btn btn-danger" value="Click here to make new token">
						</form>             </div>
          </div>
       </div>
    </div>
</section>  
</div>

<?php include './footer.php'; ?>