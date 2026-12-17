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
</script><!-- Main content -->
  <!-- Main content for Table -->
 		<section class="content">
		      <div class="row">
		        <div class="col-xs-12">
		          <div class="box">
		            <!-- /.box-header -->
		             <div class="box-body">
		             	             	
		             <h3>SMS for Birthday Student - Session 2024-25</h3>	
		             <form method="post">
	             		Type BirthDay Message Here :  <br>
		              <textarea rows="4" cols="50" maxlength="640" name="message" readonly="">Dear #name#,
Wish you a very Happy Birthday and great year ahead
- God Grace School</textarea>
		              <input type="submit" value="Send SMS">
		              <table id="example1" class="table table-bordered table-striped">
		                <thead>
		                <tr><th>Mobile</th><th>Class</th><th>Section</th><th>Name</th><th>FatherName</th><th>Gender</th><th>Birth Date</th></tr>		                </thead>
		                <tbody>
		            			                </tbody>
		                <tfoot>
		                <tr><th>Mobile</th><th>Class</th><th>Section</th><th>Name</th><th>FatherName</th><th>Gender</th><th>Birth Date</th></tr>		                
		                </tfoot>
		              </table>
		              </form>
		              
		            </div>
		          </div>
		       </div>
		    </div>
		</section> 
		
    

<!-- DataTables -->
</div>


<?php include('./footer.php'); ?>