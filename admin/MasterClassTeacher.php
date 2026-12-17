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
</script><link rel="stylesheet" type="text/css" href="https://maucomputers.com/SMS/admin/plugins/facebox/facebox.css">
<script language="javascript" src="https://maucomputers.com/SMS/admin/plugins/facebox/facebox.js"></script>
<script language="javascript">
	$(document).ready(function() {
	    $('a[rel*=facebox]').facebox();
	})
</script>	<form method="post">
  		<table class="table table-bordered table-striped">
  			<tbody>
  				<tr>
      				<th>Session</th><td>
      				<select name="sessionID" class="form-control"><option value="1">2022-23</option><option value="2">2023-24</option><option value="3" selected="">2024-25</option><option value="4">2025-26</option></select>      				</td>
      				<td><button type="submit" class="btn btn-primary btn-md">FILTER</button></td>
      			</tr>	
  			</tbody>
  		</table>
  	</form>
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <!-- /.box-header -->
             <div class="box-body">
             	              <div id="example1_wrapper" class="dataTables_wrapper form-inline dt-bootstrap"><div class="row"><div class="col-sm-6"></div><div class="col-sm-6"></div></div><div class="row"><div class="col-sm-12"><table id="example1" class="table table-bordered table-striped dataTable" role="grid">
                <thead>
                <tr role="row"><th class="sorting_disabled" rowspan="1" colspan="1">Class</th><th class="sorting_disabled" rowspan="1" colspan="1">A</th><th class="sorting_disabled" rowspan="1" colspan="1">B</th><th class="sorting_disabled" rowspan="1" colspan="1">C</th></tr>                </thead>
                <tbody>
            	            	<tr role="row" class="odd"><th><a href="include/FBox_AddEditClassTeacher.php?sessionID=3&amp;classID=14" rel="Facebox" class="btn btn-success btn-xs">10th</a></th><td>---</td><td>---</td><td>---</td></tr><tr role="row" class="even"><th><a href="include/FBox_AddEditClassTeacher.php?sessionID=3&amp;classID=4" rel="Facebox" class="btn btn-success btn-xs">1st</a></th><td>---</td><td>---</td><td>---</td></tr><tr role="row" class="odd"><th><a href="include/FBox_AddEditClassTeacher.php?sessionID=3&amp;classID=5" rel="Facebox" class="btn btn-success btn-xs">2nd</a></th><td>---</td><td>---</td><td>---</td></tr><tr role="row" class="even"><th><a href="include/FBox_AddEditClassTeacher.php?sessionID=3&amp;classID=6" rel="Facebox" class="btn btn-success btn-xs">3rd</a></th><td>---</td><td>---</td><td>---</td></tr><tr role="row" class="odd"><th><a href="include/FBox_AddEditClassTeacher.php?sessionID=3&amp;classID=7" rel="Facebox" class="btn btn-success btn-xs">4th</a></th><td>---</td><td>---</td><td>---</td></tr><tr role="row" class="even"><th><a href="include/FBox_AddEditClassTeacher.php?sessionID=3&amp;classID=8" rel="Facebox" class="btn btn-success btn-xs">5th</a></th><td>---</td><td>---</td><td>---</td></tr><tr role="row" class="odd"><th><a href="include/FBox_AddEditClassTeacher.php?sessionID=3&amp;classID=9" rel="Facebox" class="btn btn-success btn-xs">6th</a></th><td>---</td><td>---</td><td>---</td></tr><tr role="row" class="even"><th><a href="include/FBox_AddEditClassTeacher.php?sessionID=3&amp;classID=10" rel="Facebox" class="btn btn-success btn-xs">7th</a></th><td>---</td><td>---</td><td>---</td></tr><tr role="row" class="odd"><th><a href="include/FBox_AddEditClassTeacher.php?sessionID=3&amp;classID=11" rel="Facebox" class="btn btn-success btn-xs">8th</a></th><td>---</td><td>---</td><td>---</td></tr><tr role="row" class="even"><th><a href="include/FBox_AddEditClassTeacher.php?sessionID=3&amp;classID=13" rel="Facebox" class="btn btn-success btn-xs">9th</a></th><td>---</td><td>---</td><td>---</td></tr><tr role="row" class="odd"><th><a href="include/FBox_AddEditClassTeacher.php?sessionID=3&amp;classID=2" rel="Facebox" class="btn btn-success btn-xs">LKG</a></th><td>---</td><td>---</td><td>---</td></tr><tr role="row" class="even"><th><a href="include/FBox_AddEditClassTeacher.php?sessionID=3&amp;classID=1" rel="Facebox" class="btn btn-success btn-xs">Nursery</a></th><td>---</td><td>---</td><td>---</td></tr><tr role="row" class="odd"><th><a href="include/FBox_AddEditClassTeacher.php?sessionID=3&amp;classID=3" rel="Facebox" class="btn btn-success btn-xs">UKG</a></th><td>---</td><td>---</td><td>---</td></tr></tbody>
                <tfoot>
                <tr><th rowspan="1" colspan="1">Class</th><th rowspan="1" colspan="1">A</th><th rowspan="1" colspan="1">B</th><th rowspan="1" colspan="1">C</th></tr>                
                </tfoot>
              </table></div></div><div class="row"><div class="col-sm-5"></div><div class="col-sm-7"></div></div></div>
            </div>
          </div>
       </div>
    </div>
    <!-- DataTables -->
<script src="bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<!-- page script for Table-->
<script>
  $(function () {
    $('#example1').DataTable({
      'paging'      : false,
      'lengthChange': false,
      'searching'   : false,
      'ordering'    : false,
      'info'        : false,
      'autoWidth'   : false
    })
  })
</script>

</section>  </div>

<?php include('./footer.php'); ?>