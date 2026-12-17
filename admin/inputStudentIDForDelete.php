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
</script>        <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Give Here Student ID to Delete Fee Receipt<br>
              	
              	</h3>
            </div>
            <!-- /.box-header -->
             <div class="box-body">
             	<form action="index.php?opt=detailOfFeeForDelete" method="POST">
             		Student ID: <input type="number" name="studentID" required=""> <input type="submit" class="btn btn-danger" value="Fetch Detail">
             	</form> 
            </div>
          </div>
       </div>
    </div>

</section>  

</div>

<?php include('./footer.php'); ?>