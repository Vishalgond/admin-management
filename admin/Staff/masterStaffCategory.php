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
        <section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-6">
          <!-- general form elements -->
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">Staff Category Master</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form role="form" method="post">
              <div class="box-body">
                <div class="form-group">
                  <label for="ClassName">Staff Category Name</label>
                  <input type="text" class="form-control" name="name" placeholder="Enter Staff Category Name" maxlength="50" required="">

                  <input type="hidden" name="act" value="new">
                </div>
              </div>
              <!-- /.box-body -->

              <div class="box-footer">
                <button type="submit" class="btn btn-primary">Save New Staff Category</button>
              </div>
            </form>
         </div>
 	    </div>
     </div>
    </section>     
    
	<!-- Main content for Table -->
    <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              <h3 class="box-title">Staff Category List</h3>
            </div>
            <!-- /.box-header -->
             <div class="box-body">
              <div id="example1_wrapper" class="dataTables_wrapper form-inline dt-bootstrap"><div class="row"><div class="col-sm-6"><div class="dataTables_length" id="example1_length"><label>Show <select name="example1_length" aria-controls="example1" class="form-control input-sm"><option value="10">10</option><option value="25">25</option><option value="50">50</option><option value="100">100</option></select> entries</label></div></div><div class="col-sm-6"><div id="example1_filter" class="dataTables_filter"><label>Search:<input type="search" class="form-control input-sm" placeholder="" aria-controls="example1"></label></div></div></div><div class="row"><div class="col-sm-12"><table id="example1" class="table table-bordered table-striped dataTable" role="grid" aria-describedby="example1_info">
                <thead>
                <tr role="row"><th class="sorting_asc" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-sort="ascending" aria-label="ID: activate to sort column descending" style="width: 111.656px;">ID</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Staff Category Name: activate to sort column ascending" style="width: 436.344px;">Staff Category Name</th></tr>
                </thead>
                <tbody>
            						
									
									
									
									
									
									
									
				                <tr role="row" class="odd">
	                  <td class="sorting_1">1</td>
	                  <td>Principal</td>
	                  
	                </tr><tr role="row" class="even">
	                  <td class="sorting_1">2</td>
	                  <td>Teacher</td>
	                  
	                </tr><tr role="row" class="odd">
	                  <td class="sorting_1">3</td>
	                  <td>Clerk</td>
	                  
	                </tr><tr role="row" class="even">
	                  <td class="sorting_1">4</td>
	                  <td>Peon</td>
	                  
	                </tr><tr role="row" class="odd">
	                  <td class="sorting_1">5</td>
	                  <td>Management</td>
	                  
	                </tr><tr role="row" class="even">
	                  <td class="sorting_1">9</td>
	                  <td>VICE PRINCIPAL</td>
	                  
	                </tr><tr role="row" class="odd">
	                  <td class="sorting_1">10</td>
	                  <td>COORDINATOR </td>
	                  
	                </tr><tr role="row" class="even">
	                  <td class="sorting_1">11</td>
	                  <td>EXAM CONTROLLER</td>
	                  
	                </tr></tbody>
                <tfoot>
                <tr><th rowspan="1" colspan="1">ID</th><th rowspan="1" colspan="1">Staff Category Name</th></tr>
                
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