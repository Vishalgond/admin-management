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
    <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-6">
          <!-- general form elements -->
          <div class="box box-primary">
            <div class="box-header with-border">
            	&#xFEFF;            			<h3 class="box-title" style="font-size: 25px; font-weight: bold; color:red;">SMS Balance :  SMS</h3>               
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            
         </div>
 	    </div>
     </div>
    </section>     </div>


<?php include('./footer.php'); ?>