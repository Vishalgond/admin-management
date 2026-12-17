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
              <h3 class="box-title" style="color:red; font-weight: bold"><br>Student Discontinuation</h3>
              	<form method="post">
              	<input type="hidden" name="opt" value="discontinueStudent">
              		Kindly give the student ID : <input type="number" required="" name="studentID" value=""><br>
              		              			
								
              	
              	<input type="submit" value="Submit">
              	</form>
              	
              	
            </div>
            <!-- /.box-header -->
            </div>
          </div>
       </div>


</section>  

</div>

<?php include('./footer.php'); ?>