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
            <div class="box-header with-border">
              <h3 class="box-title text-danger text-bold">Warning... You are going to create new session. || नया सेसन आप ध्यानपूर्वक सोच समझकर ही बनाईएगा  </h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form class="form-horizontal" method="post" enctype="multipart/form-data">
              <div class="box-body">
               <div class="form-group">
                  <label for="sessionID" class="col-sm-2 control-label">Session Name: </label>

                  <div class="col-sm-10">
                   <input type="text" maxlength="10" name="name" required="" class="form-control" placeholder="New Session Name">
                  </div>
                </div>
               <div class="form-group">
                  <label for="sessionID" class="col-sm-2 control-label">Session Start Date: </label>

                  <div class="col-sm-10">
                   <input type="date" name="start" required="" class="form-control" placeholder="New Session Start from">
                  </div>
                </div>
               <div class="form-group">
                  <label for="sessionID" class="col-sm-2 control-label">Session End Date: </label>

                  <div class="col-sm-10">
                   <input type="date" name="end" required="" class="form-control" placeholder="New Session End on">
                  </div>
                </div>
								
              </div>
              <!-- /.box-body -->
              <div class="box-footer">
              	<input type="checkbox" required="" name="makeNewSession"> Confirm... I want to make new session
                <input type="submit" value="Make New Session" class="btn btn-danger ">
              </div>
              <!-- /.box-footer -->
            </form>
          <table class="table table-stripped">
          	<tbody><tr><th colspan="4" style="background: darkred; color:white; text-align: center">List of Available Session In Your Software</th></tr>
          	<tr><th>Session ID</th><th>Session Name</th><th>Start</th><th>End</th></tr>
          					<tr><td>1</td><td>2022-23</td><td>01 Apr 2022</td><td>31 Mar 2023</td></tr>
							<tr><td>2</td><td>2023-24</td><td>01 Apr 2023</td><td>31 Mar 2024</td></tr>
							<tr><td>3</td><td>2024-25</td><td>01 Apr 2024</td><td>31 Mar 2025</td></tr>
							<tr><td>4</td><td>2025-26</td><td>01 Apr 2025</td><td>31 Mar 2026</td></tr>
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