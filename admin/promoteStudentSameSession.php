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
</script>    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title"><br>Student Promotion 
              	<form>
              		<input type="hidden" name="opt" value="promoteStudentSameSession">
              	Mid Session Transfer : <select name="fromSession" class=""><option value="1">2022-23</option><option value="2">2023-24</option><option value="3">2024-25</option><option value="4">2025-26</option></select>						<br>
						Transfer From Class <select name="fromClass" class=""><option value="14">10th</option><option value="4">1st</option><option value="5">2nd</option><option value="6">3rd</option><option value="7">4th</option><option value="8">5th</option><option value="9">6th</option><option value="10">7th</option><option value="11">8th</option><option value="13">9th</option><option value="2">LKG</option><option value="1" selected="">Nursery</option><option value="3">UKG</option></select>						&amp; Section <select name="fromSection" class=""><option value="1" selected="">A</option><option value="2">B</option><option value="3">C</option></select>						==&gt; To Class <select name="toClass" class=""><option value="14">10th</option><option value="4">1st</option><option value="5">2nd</option><option value="6">3rd</option><option value="7">4th</option><option value="8">5th</option><option value="9">6th</option><option value="10">7th</option><option value="11">8th</option><option value="13">9th</option><option value="2" selected="">LKG</option><option value="1">Nursery</option><option value="3">UKG</option></select>						&amp; Section <select name="toSection" class=""><option value="1" selected="">A</option><option value="2">B</option><option value="3">C</option></select>					              	<input type="submit" value="NEXT">
              	</form>
              	</h3>
              	
            </div>
            <!-- /.box-header -->
             <div class="box-body">
             	              <form method="post">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr><th colspan="7" class="text-center">SESSION : ---  </th><th colspan="2" class="text-center"><input type="checkbox" id="ckbCheckAll" checked=""> <span style="color:red; font-weight: bold">Check / Uncheck All </span></th></tr><tr class="text-center"> <th>Sr.</th><th>ID</th><th>Name</th><th>Father Name</th><th>Class</th><th>Section</th><th>Gender</th><th> Select</th></tr>                </thead>
                <tbody>
            	<input type="hidden" name="opt" value="promoteStudentSameSession">
                <input type="hidden" name="fromSESSION" value="-1">
                <input type="hidden" name="fromCLASS" value="1">
                <input type="hidden" name="fromSECTION" value="1}">
                
                <input type="hidden" name="toCLASS" value="2">
                <input type="hidden" name="toSECTION" value="1">
                
            	                </tbody>
                
                <tfoot>
                <tr><th colspan="7" class="text-center">SESSION : ---  </th><th colspan="2" class="text-center"><input type="checkbox" id="ckbCheckAll" checked=""> <span style="color:red; font-weight: bold">Check / Uncheck All </span></th></tr><tr class="text-center"> <th>Sr.</th><th>ID</th><th>Name</th><th>Father Name</th><th>Class</th><th>Section</th><th>Gender</th><th> Select</th></tr>                
                </tfoot>
              </table>
                            
              </form>
            </div>
          </div>
       </div>
    </div>
    <!-- DataTables -->
<!-- page script for Table-->

</section>  

</div>


<?php include('./footer.php'); ?>