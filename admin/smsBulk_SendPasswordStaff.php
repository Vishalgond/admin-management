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
</script>	<section class="">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
          	<form method="post">
          		<table class="table table-bordered table-striped">
          			<tbody>
          				<tr>
	          				<th>Category</th>
	          					          				<td><select name="staff_category" class="form-control"><option value="All">All</option><option value="3">Clerk</option><option value="10">COORDINATOR </option><option value="11">EXAM CONTROLLER</option><option value="5">Management</option><option value="4">Peon</option><option value="1">Principal</option><option value="2">Teacher</option><option value="9">VICE PRINCIPAL</option></select></td>
	          				
	          				<td><button type="submit" class="btn btn-primary btn-md">FILTER</button></td>
	          			</tr>	
          			</tbody>
          		</table>
          	</form>
    	  </div>
    	</div>
      </div>
    </section>
   
    		<section class="content">
		      <div class="row">
		        <div class="col-xs-12">
		          <div class="box">
		            <!-- /.box-header -->
		             <div class="box-body">
		             <h2>0 SMS send successfully.... </h2>					
		             			             	
		             	
		             <form method="post">
	             		Template Message :  <br>
	             				              <textarea rows="4" readonly="" cols="50" maxlength="640" name="message">Dear #name#, Open https://montessorischool.org.inLogin_College_Staff/ for online classes. Mobile:#mobile#, Reg.No:#regno#,Password:#password#--MONTESSORI GLOBAL SCHOOL</textarea>
		              <input type="submit" value="Send SMS">
		              <br><input type="checkbox" onchange="checkAll(this)" name="chk[]" checked=""><span style="color:red; font-weight: bold"> Check All </span><table id="example1" class="table table-bordered table-striped">
		                <thead>
		                <tr><th>Mobile</th><th>Name</th><th>Post</th></tr>		                </thead>
		                <tbody>
		            			
							
							
							
									                </tbody>
		                <tfoot>
		                <tr><th>Mobile</th><th>Name</th><th>Post</th></tr>		                
		                </tfoot>
		              </table>
		              </form>
		              
		            </div>
		          </div>
		       </div>
		    </div>
		</section> 
		<script>
			 function checkAll(ele) {
		     var checkboxes = document.getElementsByTagName('input');
		     if (ele.checked) {
		         for (var i = 0; i < checkboxes.length; i++) {
		             if (checkboxes[i].type == 'checkbox') {
		                 checkboxes[i].checked = true;
		             }
		         }
		     } else {
		         for (var i = 0; i < checkboxes.length; i++) {
		             console.log(i)
		             if (checkboxes[i].type == 'checkbox') {
		                 checkboxes[i].checked = false;
		             }
		         }
		     }
		 }
		</script>
    

<!-- DataTables -->
</div>

<?php include('./footer.php'); ?>