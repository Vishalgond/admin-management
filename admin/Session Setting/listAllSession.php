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
</script>
	<section class="content-header">
      <h1>
        Add New Session
      </h1>
    </section>

    <!-- Main content -->
    <section class="contentpc">
      <div class="row">
		<div class="col-sm-12">
          <!-- Horizontal Form -->
          <div class="box box-info">
                        
          <table class="table table-stripped">
          	<tbody><tr><th colspan="4" style="background: darkred; color:white; text-align: center">List of Available Session In Your Software</th></tr>
          	<tr><th>Session ID</th><th>Session Name</th><th>Start</th><th>End</th></tr>
          					<tr><td>
					<form method="post">
	               		<input type="hidden" name="editSessionID" value="1"><input type="submit" class="btn btn-success btn-xs" value="Edit Session "> : 1	               	</form>
	                
				</td><td>2022-23</td><td>01 Apr 2022</td><td>31 Mar 2023</td></tr>
							<tr><td>
					<form method="post">
	               		<input type="hidden" name="editSessionID" value="2"><input type="submit" class="btn btn-success btn-xs" value="Edit Session "> : 2	               	</form>
	                
				</td><td>2023-24</td><td>01 Apr 2023</td><td>31 Mar 2024</td></tr>
							<tr><td>
					<form method="post">
	               		<input type="hidden" name="editSessionID" value="3"><input type="submit" class="btn btn-success btn-xs" value="Edit Session "> : 3	               	</form>
	                
				</td><td>2024-25</td><td>01 Apr 2024</td><td>31 Mar 2025</td></tr>
							<tr><td>
					<form method="post">
	               		<input type="hidden" name="editSessionID" value="4"><input type="submit" class="btn btn-success btn-xs" value="Edit Session "> : 4	               	</form>
	                
				</td><td>2025-26</td><td>01 Apr 2025</td><td>31 Mar 2026</td></tr>
			          </tbody></table>
          </div>
          <!-- /.box -->
          
          
        </div>
        <!--/.col (right) -->
      </div>
      <!-- /.row -->
    </section>
		
	</div>


<?php include('./footer.php'); ?>