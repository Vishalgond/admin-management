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
</script><link rel="stylesheet" type="text/css" href="https://maucomputers.com/SMS/admin/plugins/facebox/facebox.css">
<script language="javascript" src="https://maucomputers.com/SMS/admin/plugins/facebox/facebox.js"></script>
<script language="javascript">
	$(document).ready(function() {
	    $('a[rel*=facebox]').facebox();
	})
</script>

<!-- Main content -->

   <style>
   	.smallFont{
   		font-size:10px;
   	}
   </style> 
   <!-- Main content for Table -->


    <section class="content">
      <div class="row">
        <div class="col-xs-12">
        	<div class="box">
	            <div class="box-header">
	            		              <h3 class="box-title">Set Exam Schedule for Exam : </h3> <form method="post" style="display:inline"><select name="examname" class=""></select>&nbsp;&nbsp;<input type="submit" class="btn btn-xs btn-primary" name="submit_button" value="Show Exam Schedule"></form>
	            </div>
	            
	            <!-- /.box-header -->
	        	          </div>	
        	
          
       </div>
    </div>
</section>  
</div>

<?php include('./footer.php'); ?>