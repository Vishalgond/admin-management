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
            <div class="box-header">
              <h3 class="box-title">Set Annual Attendance for :  
              <form method="post" style="display:inline">
              	Session : <select name="session" class=""><option value="1">2022-23</option><option value="2">2023-24</option><option value="3" selected="">2024-25</option><option value="4">2025-26</option></select>&nbsp;&nbsp;
              	Class : <select name="class" class=""><option value="14">10th</option><option value="4">1st</option><option value="5">2nd</option><option value="6">3rd</option><option value="7">4th</option><option value="8">5th</option><option value="9">6th</option><option value="10">7th</option><option value="11">8th</option><option value="13">9th</option><option value="2">LKG</option><option value="1">Nursery</option><option value="3">UKG</option></select>&nbsp;&nbsp;
              	Section : <select name="section" class=""><option value="1">A</option><option value="2">B</option><option value="3">C</option></select>&nbsp;&nbsp;
              	<input type="submit" class="btn btn-xs btn-primary" value="Show Detail">
              </form>
              </h3>
             
            </div>
            <!-- /.box-header -->
             <div class="box-body">
             
             <input type="number" min="0" step="1" max="366" name="presentBulk" id="presentBulk"><input type="submit" value="Add in all Present" onclick="presentBulk()" class="btn btn-xs btn-danger">  &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
             <input type="number" min="0" step="1" max="366" name="totalDayBulk" id="totalDayBulk"><input type="submit" value="Add in all total day" onclick="totalDayBulk()" class="btn btn-xs btn-success"> 
             <form method="post">
             	<div style="width: 100%; text-align: right">
             	<input type="submit" value="Update the Annual Attendance value" class="btn btn-warning">
             	<input type="hidden" name="session" value="3">
             	<input type="hidden" name="class" value="0">
             	<input type="hidden" name="section" value="0">
             	<input type="hidden" name="action" value="Digital Bharat">
             	</div>
              <table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr>
                  <th>Roll</th>
                  <th>Name</th>
                  <th>Present</th>
                  <th>Total Day</th>
                  <th>%</th>
                </tr>
                
                </thead>
                <tbody>
                	                </tbody>
                
              </table>
              <div style="width: 100%; text-align: right">
              <input type="submit" value="Update the Annual Attendance value" class="btn btn-warning">
              </div>
          </form>
            </div>
          </div>
       </div>
    </div>
</section>  

<!-- DataTables -->
<script src="bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<script>
	function totalDayBulk(){
		var day=$('#totalDayBulk').val();
		$('.totalDay').val(day);
	}
	function presentBulk(){
		var day=$('#presentBulk').val();
		$('.present').val(day);
	}
	
</script>
<!-- page script for Table-->
<!--
<script>
  $(function () {
    $('#example1').DataTable()
    $('#example2').DataTable({
      'paging'      : true,
      'lengthChange': false,
      'searching'   : false,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false
    })
  })
</script>
--></div>


<?php include('./footer.php'); ?>