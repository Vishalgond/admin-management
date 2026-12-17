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
</script>	<!-- Main content -->
    <section class="content">
  <div class="row">
    <!-- left column -->
    <div class="col-md-6">
      <!-- general form elements -->
      <div class="box box-primary">
        <div class="box-header with-border">
          <h3 class="box-title">Class Master</h3>
        </div>
        <!-- /.box-header -->
        <!-- form start -->
        <form role="form" method="post">
          <div class="box-body">
            <div class="form-group">
              <label for="ClassName">Class Name</label>
              <input type="text" class="form-control" name="name" placeholder="Enter Class Name" value="" required="">
              <input type="hidden" name="oldID" value="0">
              <input type="hidden" name="act" value="Save New">
            </div>
          </div>
          <!-- /.box-body -->

          <div class="box-footer">
            <button type="submit" class="btn btn-success">Save New the Class</button>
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
          <h3 class="box-title">Class List</h3>
        </div>
        <!-- /.box-header -->
          <div class="box-body">
          <div id="example2_wrapper" class="dataTables_wrapper form-inline dt-bootstrap"><div class="row"><div class="col-sm-6"></div><div class="col-sm-6"><div id="example2_filter" class="dataTables_filter"><label>Search:<input type="search" class="form-control input-sm" placeholder="" aria-controls="example2"></label></div></div></div><div class="row"><div class="col-sm-12"><table id="example2" class="table table-bordered table-striped dataTable" role="grid" aria-describedby="example2_info">
            <thead>
            <tr role="row"><th class="sorting_asc" tabindex="0" aria-controls="example2" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Sr: activate to sort column descending">Sr</th><th class="sorting" tabindex="0" aria-controls="example2" rowspan="1" colspan="1" aria-label="Class Name: activate to sort column ascending">Class Name</th><th class="sorting" tabindex="0" aria-controls="example2" rowspan="1" colspan="1" aria-label="Action: activate to sort column ascending">Action</th></tr>
            </thead>
            <tbody>
                
          
          
          
          
          
          
          
          
          
          
          
          
                <tr role="row" class="odd">
                <td class="sorting_1">1</td>
                <td>10th</td>
                <td>
                  <a href="index.php?opt=masterClass&amp;editID=14" class="btn btn-primary btn-xs">Edit</a>
                  <a href="index.php?opt=masterClass&amp;editID=14&amp;action=delete" class="btn btn-danger btn-xs">Del</a>
                </td>
                
              </tr><tr role="row" class="even">
                <td class="sorting_1">2</td>
                <td>1st</td>
                <td>
                  <a href="index.php?opt=masterClass&amp;editID=4" class="btn btn-primary btn-xs">Edit</a>
                  <a href="index.php?opt=masterClass&amp;editID=4&amp;action=delete" class="btn btn-danger btn-xs">Del</a>
                </td>
                
              </tr><tr role="row" class="odd">
                <td class="sorting_1">3</td>
                <td>2nd</td>
                <td>
                  <a href="index.php?opt=masterClass&amp;editID=5" class="btn btn-primary btn-xs">Edit</a>
                  <a href="index.php?opt=masterClass&amp;editID=5&amp;action=delete" class="btn btn-danger btn-xs">Del</a>
                </td>
                
              </tr><tr role="row" class="even">
                <td class="sorting_1">4</td>
                <td>3rd</td>
                <td>
                  <a href="index.php?opt=masterClass&amp;editID=6" class="btn btn-primary btn-xs">Edit</a>
                  <a href="index.php?opt=masterClass&amp;editID=6&amp;action=delete" class="btn btn-danger btn-xs">Del</a>
                </td>
                
              </tr><tr role="row" class="odd">
                <td class="sorting_1">5</td>
                <td>4th</td>
                <td>
                  <a href="index.php?opt=masterClass&amp;editID=7" class="btn btn-primary btn-xs">Edit</a>
                  <a href="index.php?opt=masterClass&amp;editID=7&amp;action=delete" class="btn btn-danger btn-xs">Del</a>
                </td>
                
              </tr><tr role="row" class="even">
                <td class="sorting_1">6</td>
                <td>5th</td>
                <td>
                  <a href="index.php?opt=masterClass&amp;editID=8" class="btn btn-primary btn-xs">Edit</a>
                  <a href="index.php?opt=masterClass&amp;editID=8&amp;action=delete" class="btn btn-danger btn-xs">Del</a>
                </td>
                
              </tr><tr role="row" class="odd">
                <td class="sorting_1">7</td>
                <td>6th</td>
                <td>
                  <a href="index.php?opt=masterClass&amp;editID=9" class="btn btn-primary btn-xs">Edit</a>
                  <a href="index.php?opt=masterClass&amp;editID=9&amp;action=delete" class="btn btn-danger btn-xs">Del</a>
                </td>
                
              </tr><tr role="row" class="even">
                <td class="sorting_1">8</td>
                <td>7th</td>
                <td>
                  <a href="index.php?opt=masterClass&amp;editID=10" class="btn btn-primary btn-xs">Edit</a>
                  <a href="index.php?opt=masterClass&amp;editID=10&amp;action=delete" class="btn btn-danger btn-xs">Del</a>
                </td>
                
              </tr><tr role="row" class="odd">
                <td class="sorting_1">9</td>
                <td>8th</td>
                <td>
                  <a href="index.php?opt=masterClass&amp;editID=11" class="btn btn-primary btn-xs">Edit</a>
                  <a href="index.php?opt=masterClass&amp;editID=11&amp;action=delete" class="btn btn-danger btn-xs">Del</a>
                </td>
                
              </tr><tr role="row" class="even">
                <td class="sorting_1">10</td>
                <td>9th</td>
                <td>
                  <a href="index.php?opt=masterClass&amp;editID=13" class="btn btn-primary btn-xs">Edit</a>
                  <a href="index.php?opt=masterClass&amp;editID=13&amp;action=delete" class="btn btn-danger btn-xs">Del</a>
                </td>
                
              </tr><tr role="row" class="odd">
                <td class="sorting_1">11</td>
                <td>LKG</td>
                <td>
                  <a href="index.php?opt=masterClass&amp;editID=2" class="btn btn-primary btn-xs">Edit</a>
                  <a href="index.php?opt=masterClass&amp;editID=2&amp;action=delete" class="btn btn-danger btn-xs">Del</a>
                </td>
                
              </tr><tr role="row" class="even">
                <td class="sorting_1">12</td>
                <td>Nursery</td>
                <td>
                  <a href="index.php?opt=masterClass&amp;editID=1" class="btn btn-primary btn-xs">Edit</a>
                  <a href="index.php?opt=masterClass&amp;editID=1&amp;action=delete" class="btn btn-danger btn-xs">Del</a>
                </td>
                
              </tr><tr role="row" class="odd">
                <td class="sorting_1">13</td>
                <td>UKG</td>
                <td>
                  <a href="index.php?opt=masterClass&amp;editID=3" class="btn btn-primary btn-xs">Edit</a>
                  <a href="index.php?opt=masterClass&amp;editID=3&amp;action=delete" class="btn btn-danger btn-xs">Del</a>
                </td>
                
              </tr></tbody>
            <tfoot>
            <tr><th rowspan="1" colspan="1">Sr</th><th rowspan="1" colspan="1">Class Name</th><th rowspan="1" colspan="1">Action</th></tr>
            
            </tfoot>
          </table></div></div><div class="row"><div class="col-sm-5"><div class="dataTables_info" id="example2_info" role="status" aria-live="polite">Showing 1 to 13 of 13 entries</div></div><div class="col-sm-7"></div></div></div>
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
      'paging'      : false,
      'lengthChange': false,
      'searching'   : true,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false
    })
  })
</script>
</div>

<?php include('./footer.php'); ?>