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
		             
						
		             <form method="post">
		             	<h3>Change T.C. Format<br><br>
		             	
		             	<br><input type="radio" name="tcformat" value="TCFile_1.digital" checked=""> Format 1 (As per State Board)
		             	<br><input type="radio" name="tcformat" value="TCFile_2.digital"> Format 2 (As per C.B.S.E.)
		             	<br><br><input type="submit" name="changeTCFormat" value="Set New Format" class="btn btn-success">
		             	</h3>
		            	
		              
		              </form>
		              
		            </div>
		          </div>
		       </div>
		    </div>
		</section> 
</div>


<?php include('./footer.php'); ?>