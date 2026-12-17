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
</script><section class="content-header">
	   <h4><form method="post">Date : <input type="date" value="2025-02-28" name="date"><input type="submit" value="Select Date" class="btn btn-success btn-xs"></form></h4>   
    </section>
    <!-- Main content -->
    <section class="content">
      <div class="row">
		<div class="col-sm-12">
          <!-- Horizontal Form -->
          <div class="box box-primary">
	            <!-- /.box-header -->
	            <!-- form start -->
	            
	            	            <style>
	            	th{text-align:center;}
	            </style>
	            
	            
				<table border="1" style="border-collapse: collapse; font-size: 16px; width: 100%; text-align: center">
					<tbody><tr><th colspan="4">List of Absent Students as on 28 Feb 2025</th></tr>
					<tr><th>Sr.</th><th>Class</th><th>Roll No</th><th>Name</th></tr>
										
					
	            </tbody></table>
	              
	            <!-- /.box-body -->
	            
	         </div>
        </div>
      </div>
  	</section>
  	</div>

<?php include('./footer.php'); ?>