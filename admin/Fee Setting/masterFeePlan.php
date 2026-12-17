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
  
	<link rel="stylesheet" type="text/css" href="https://maucomputers.com/SMS/admin/plugins/facebox/facebox.css">
<script language="javascript" src="https://maucomputers.com/SMS/admin/plugins/facebox/facebox.js"></script>
<script language="javascript">
	$(document).ready(function() {
	    $('a[rel*=facebox]').facebox();
	})
</script>	
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Fee Plan Master </h3>
            </div>
            <!-- /.box-header -->
             <div class="box-body">
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr><th>Class</th>
					 
				</tr>
                </thead>
                <tbody>
            	<tr><td><a href="include/FBox_modifyPlan.php?editID=14&amp;sessionID=3" rel="facebox" class="btn btn-primary btn-xs">10th</a></td></tr><tr><td><a href="include/FBox_modifyPlan.php?editID=4&amp;sessionID=3" rel="facebox" class="btn btn-primary btn-xs">1st</a></td></tr><tr><td><a href="include/FBox_modifyPlan.php?editID=5&amp;sessionID=3" rel="facebox" class="btn btn-primary btn-xs">2nd</a></td></tr><tr><td><a href="include/FBox_modifyPlan.php?editID=6&amp;sessionID=3" rel="facebox" class="btn btn-primary btn-xs">3rd</a></td></tr><tr><td><a href="include/FBox_modifyPlan.php?editID=7&amp;sessionID=3" rel="facebox" class="btn btn-primary btn-xs">4th</a></td></tr><tr><td><a href="include/FBox_modifyPlan.php?editID=8&amp;sessionID=3" rel="facebox" class="btn btn-primary btn-xs">5th</a></td></tr><tr><td><a href="include/FBox_modifyPlan.php?editID=9&amp;sessionID=3" rel="facebox" class="btn btn-primary btn-xs">6th</a></td></tr><tr><td><a href="include/FBox_modifyPlan.php?editID=10&amp;sessionID=3" rel="facebox" class="btn btn-primary btn-xs">7th</a></td></tr><tr><td><a href="include/FBox_modifyPlan.php?editID=11&amp;sessionID=3" rel="facebox" class="btn btn-primary btn-xs">8th</a></td></tr><tr><td><a href="include/FBox_modifyPlan.php?editID=13&amp;sessionID=3" rel="facebox" class="btn btn-primary btn-xs">9th</a></td></tr><tr><td><a href="include/FBox_modifyPlan.php?editID=2&amp;sessionID=3" rel="facebox" class="btn btn-primary btn-xs">LKG</a></td></tr><tr><td><a href="include/FBox_modifyPlan.php?editID=1&amp;sessionID=3" rel="facebox" class="btn btn-primary btn-xs">Nursery</a></td></tr><tr><td><a href="include/FBox_modifyPlan.php?editID=3&amp;sessionID=3" rel="facebox" class="btn btn-primary btn-xs">UKG</a></td></tr>                </tbody>
                <tfoot>
                <tr><th>Class</th>
					 
				</tr>
                
                </tfoot>
              </table>
            </div>
          </div>
       </div>
    </div>
</section>  
</div>



<?php include('./footer.php'); ?>