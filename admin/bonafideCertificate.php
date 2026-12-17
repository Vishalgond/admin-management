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
	          				<th>Session</th>
	          				<td><select name="session" class="form-control"><option value="1">2022-23</option><option value="2">2023-24</option><option value="3" selected="">2024-25</option><option value="4">2025-26</option></select></td>
	          				<th>Class</th>
	          				<td><select name="class" class="form-control"><option value="All">All</option><option value="14">10th</option><option value="4">1st</option><option value="5">2nd</option><option value="6">3rd</option><option value="7">4th</option><option value="8">5th</option><option value="9">6th</option><option value="10">7th</option><option value="11">8th</option><option value="13">9th</option><option value="2">LKG</option><option value="1" selected="">Nursery</option><option value="3">UKG</option></select></td>
	          				<th>Section</th>
	          				<td><select name="section" class="form-control"><option value="All">All</option><option value="1" selected="">A</option><option value="2">B</option><option value="3">C</option></select></td>
	          				<td><button type="submit" class="btn btn-primary btn-md">FILTER</button></td>
	          				<td><select name="set_bonafide_title" id="set_bonafide_title" onchange="test()">

	<option value="latterHead.jpg">Large Format</option>
	
	<option value="latterHead_small.jpg">Small Format</option>
	
	

	
</select> 


<script>
	function test(){
		
		var result=$("#set_bonafide_title").find(":selected").val();
		$.ajax({
			url:"include/bonafide_title_backend.php",
			type:"post",
			data:{action:'bonafide_title',value:result},
			success:function(data,status){
				
			}
			});
		}
</script>
</td>
				            <td><a href="index.php?opt=bonafideTextSetting" class="form-control btn btn-danger" target="_blank">Edit Text</a></td>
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
					
		             			             		
		             <form method="post">
		             	<input type="hidden" name="session" value="3">
		             	<input type="hidden" name="class" value="1">
		             	<input type="hidden" name="section" value="1">
		              <br><table id="example1" class="table table-bordered table-striped">
		                <thead>
		                <tr><th>Mobile</th><th>Class</th><th>Section</th><th>Name</th><th>FatherName</th><th>M/F</th><th>Action</th></tr>		                </thead>
		                <tbody>
		            			
							
									                </tbody>
		                <tfoot>
		                <tr><th>Mobile</th><th>Class</th><th>Section</th><th>Name</th><th>FatherName</th><th>M/F</th><th>Action</th></tr>		                
		                </tfoot>
		              </table>
		              </form>
		              
		            </div>
		          </div>
		       </div>
		    </div>
		</section> 
</div>

<?php include('./footer.php'); ?>