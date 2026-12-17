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
</script><section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
         
         
          <div class="box box-primary">
            <div class="box-header with-border">
              <h1>Change Student Status to Active</h1>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <style>
            	.highlight{
            		background:#fcc1c1;
            	}
            </style>
              <div class="box-body">
                <div class="form-group">
            		<form role="form" method="post" enctype="multipart/form-data">
                	<table class="table table-bordered table-striped" style="width:100%;">
						<tbody><tr>
							<th class="highlight">Student ID </th>
							<td class="highlight">
								<input type="number" min="1" step="1" name="studentID" class="form-control" placeholder="ID of Student" "="">
							
							</td><th>
								<input type="submit" name="checkSTD" value="Check" class="form-control btn btn-danger">								
							</th>
						</tr>
					</tbody></table>
				
												
						
						
						
					
                	
	                  
                </form></div>
              </div>
             
            
            
            
         </div>
         
 	    </div>
     </div>
    </section> 
    
</div>


<?php include('./footer.php'); ?>