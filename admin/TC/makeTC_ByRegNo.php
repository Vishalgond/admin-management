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
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Make TC by Student ID</h3>
              &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
              <a href="index.php?opt=listStudent_Admin_ForTC" class="btn btn-warning btn-sm">Back to TC List</a>
            </div>
            <!-- /.box-header -->
             <div class="box-body">
             	<form method="post">
				<table width="100%" class="table table-stripped">
					<tbody><tr><th>Student Reg. No</th>
						<td>
							<input type="number" name="studentRegNo" min="0" max="100000" step="1" class="form-control" placeholder="student registration number" required="">
						</td>
					</tr>
					<tr><td colspan="2"><input type="submit" value="Check for TC" class="btn btn-success form-control"></td></tr>
				</tbody></table>
              
              	
              </form>
            </div>
          </div>
       </div>
    </div>
</section>  </div>


<?php include('./footer.php'); ?>