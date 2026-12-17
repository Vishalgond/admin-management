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
    <link rel="stylesheet" type="text/css" href="https://maucomputers.com/SMS/admin/plugins/facebox/facebox.css">
<script language="javascript" src="https://maucomputers.com/SMS/admin/plugins/facebox/facebox.js"></script>
<script language="javascript">
	$(document).ready(function() {
	    $('a[rel*=facebox]').facebox();
	})
</script>   <!-- Main content for Table -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Grade List</h3> <a href="include/FBox_AddGrade.php" rel="Facebox"> <button class="btn btn-primary btn-xs">Add New Grade</button></a>
            </div>
            <!-- /.box-header -->
             <div class="box-body">
              <div id="example1_wrapper" class="dataTables_wrapper form-inline dt-bootstrap"><div class="row"><div class="col-sm-6"><div class="dataTables_length" id="example1_length"><label>Show <select name="example1_length" aria-controls="example1" class="form-control input-sm"><option value="10">10</option><option value="25">25</option><option value="50">50</option><option value="100">100</option></select> entries</label></div></div><div class="col-sm-6"><div id="example1_filter" class="dataTables_filter"><label>Search:<input type="search" class="form-control input-sm" placeholder="" aria-controls="example1"></label></div></div></div><div class="row"><div class="col-sm-12"><table id="example1" class="table table-bordered table-striped dataTable" role="grid" aria-describedby="example1_info">
                <thead>
                <tr role="row"><th class="sorting_asc" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-sort="ascending" aria-label="ID: activate to sort column descending" style="width: 94.4375px;">ID</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Grade Name: activate to sort column ascending" style="width: 254.25px;">Grade Name</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Action: activate to sort column ascending" style="width: 160.312px;">Action</th></tr>
                </thead>
                <tbody>
            						
									
									
									
									
									
									
									
				                <tr role="row" class="odd">
	                  <td class="sorting_1">1</td>
	                  <td>A+</td>
	                  
	                      <td>
	                  	<a href="include/FBox_AddGrade.php?editID=1" rel="Facebox"><button class="btn btn-primary btn-xs">Edit</button></a>
	                  	
	                  	
	                  </td>
	                </tr><tr role="row" class="even">
	                  <td class="sorting_1">2</td>
	                  <td>A</td>
	                  
	                      <td>
	                  	<a href="include/FBox_AddGrade.php?editID=2" rel="Facebox"><button class="btn btn-primary btn-xs">Edit</button></a>
	                  	
	                  	
	                  </td>
	                </tr><tr role="row" class="odd">
	                  <td class="sorting_1">3</td>
	                  <td>B</td>
	                  
	                      <td>
	                  	<a href="include/FBox_AddGrade.php?editID=3" rel="Facebox"><button class="btn btn-primary btn-xs">Edit</button></a>
	                  	
	                  	
	                  </td>
	                </tr><tr role="row" class="even">
	                  <td class="sorting_1">4</td>
	                  <td>C</td>
	                  
	                      <td>
	                  	<a href="include/FBox_AddGrade.php?editID=4" rel="Facebox"><button class="btn btn-primary btn-xs">Edit</button></a>
	                  	
	                  	
	                  </td>
	                </tr><tr role="row" class="odd">
	                  <td class="sorting_1">5</td>
	                  <td>D</td>
	                  
	                      <td>
	                  	<a href="include/FBox_AddGrade.php?editID=5" rel="Facebox"><button class="btn btn-primary btn-xs">Edit</button></a>
	                  	
	                  	
	                  </td>
	                </tr><tr role="row" class="even">
	                  <td class="sorting_1">6</td>
	                  <td>E</td>
	                  
	                      <td>
	                  	<a href="include/FBox_AddGrade.php?editID=6" rel="Facebox"><button class="btn btn-primary btn-xs">Edit</button></a>
	                  	
	                  	
	                  </td>
	                </tr><tr role="row" class="odd">
	                  <td class="sorting_1">7</td>
	                  <td>Abs.</td>
	                  
	                      <td>
	                  	<a href="include/FBox_AddGrade.php?editID=7" rel="Facebox"><button class="btn btn-primary btn-xs">Edit</button></a>
	                  	
	                  	
	                  </td>
	                </tr><tr role="row" class="even">
	                  <td class="sorting_1">8</td>
	                  <td>---</td>
	                  
	                      <td>
	                  	<a href="include/FBox_AddGrade.php?editID=8" rel="Facebox"><button class="btn btn-primary btn-xs">Edit</button></a>
	                  	
	                  	
	                  </td>
	                </tr></tbody>
                <tfoot>
                <tr><th rowspan="1" colspan="1">ID</th><th rowspan="1" colspan="1">Grade Name</th><th rowspan="1" colspan="1">Action</th></tr>
                
                </tfoot>
              </table></div></div><div class="row"><div class="col-sm-5"><div class="dataTables_info" id="example1_info" role="status" aria-live="polite">Showing 1 to 8 of 8 entries</div></div><div class="col-sm-7"><div class="dataTables_paginate paging_simple_numbers" id="example1_paginate"><ul class="pagination"><li class="paginate_button previous disabled" id="example1_previous"><a href="#" aria-controls="example1" data-dt-idx="0" tabindex="0">Previous</a></li><li class="paginate_button active"><a href="#" aria-controls="example1" data-dt-idx="1" tabindex="0">1</a></li><li class="paginate_button next disabled" id="example1_next"><a href="#" aria-controls="example1" data-dt-idx="2" tabindex="0">Next</a></li></ul></div></div></div></div>
            </div>
          </div>
       </div>
    </div>
</section>  

<!-- DataTables -->
<script src="bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<!-- page script for Table-->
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
</div>

<?php include('./footer.php'); ?>