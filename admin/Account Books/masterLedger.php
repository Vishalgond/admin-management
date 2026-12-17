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
              <h3 class="box-title">Ledger Item List</h3> <a href="include/FBox_AddLedger.php" rel="Facebox"> <button class="btn btn-primary btn-xs">Add New Ledger</button></a>
            </div>
            <!-- /.box-header -->
             <div class="box-body">
              <div id="example1_wrapper" class="dataTables_wrapper form-inline dt-bootstrap"><div class="row"><div class="col-sm-6"><div class="dataTables_length" id="example1_length"><label>Show <select name="example1_length" aria-controls="example1" class="form-control input-sm"><option value="10">10</option><option value="25">25</option><option value="50">50</option><option value="100">100</option></select> entries</label></div></div><div class="col-sm-6"><div id="example1_filter" class="dataTables_filter"><label>Search:<input type="search" class="form-control input-sm" placeholder="" aria-controls="example1"></label></div></div></div><div class="row"><div class="col-sm-12"><table id="example1" class="table table-bordered table-striped dataTable" role="grid" aria-describedby="example1_info"> 
                <thead>
                <tr role="row"><th class="sorting_asc" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Ledger Name: activate to sort column descending" style="width: 157.781px;">Ledger Name</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Under Group: activate to sort column ascending" style="width: 110.516px;">Under Group</th><th class="text-right sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Opening Balance: activate to sort column ascending" style="width: 141.625px;">Opening Balance</th><th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Action: activate to sort column ascending" style="width: 60.0781px;">Action</th></tr>
                </thead>
                <tbody>
            						
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
									
				                <tr role="row" class="odd">
	                  <td class="sorting_1">Additional Fee</td>
	                  <td>Direct Income</td>
	                  <td class="text-right">0.00</td>
	                  
	                  <td>
	                  	                  	<a href="include/FBox_AddLedger.php?editID=-2" rel="Facebox"><button class="btn btn-primary btn-xs">Edit</button></a>
	                  	                  	
	                  </td>
	                </tr><tr role="row" class="even">
	                  <td class="sorting_1">Admission Fee</td>
	                  <td>Fee Received</td>
	                  <td class="text-right">0.00</td>
	                  
	                  <td>
	                  	                  	
	                  </td>
	                </tr><tr role="row" class="odd">
	                  <td class="sorting_1">Bank 1 A/c</td>
	                  <td>Bank</td>
	                  <td class="text-right">0.00</td>
	                  
	                  <td>
	                  	                  	<a href="include/FBox_AddLedger.php?editID=13" rel="Facebox"><button class="btn btn-primary btn-xs">Edit</button></a>
	                  	                  	
	                  </td>
	                </tr><tr role="row" class="even">
	                  <td class="sorting_1">Bank A/c</td>
	                  <td>Bank</td>
	                  <td class="text-right">0.00</td>
	                  
	                  <td>
	                  	                  	<a href="include/FBox_AddLedger.php?editID=12" rel="Facebox"><button class="btn btn-primary btn-xs">Edit</button></a>
	                  	                  	
	                  </td>
	                </tr><tr role="row" class="odd">
	                  <td class="sorting_1">Capital A/c</td>
	                  <td>Capital</td>
	                  <td class="text-right">0.00</td>
	                  
	                  <td>
	                  	                  	<a href="include/FBox_AddLedger.php?editID=15" rel="Facebox"><button class="btn btn-primary btn-xs">Edit</button></a>
	                  	                  	
	                  </td>
	                </tr><tr role="row" class="even">
	                  <td class="sorting_1">Cash </td>
	                  <td>Cash</td>
	                  <td class="text-right">0.00</td>
	                  
	                  <td>
	                  	                  	<a href="include/FBox_AddLedger.php?editID=11" rel="Facebox"><button class="btn btn-primary btn-xs">Edit</button></a>
	                  	                  	
	                  </td>
	                </tr><tr role="row" class="odd">
	                  <td class="sorting_1">Concession in Fee</td>
	                  <td>Direct Income</td>
	                  <td class="text-right">0.00</td>
	                  
	                  <td>
	                  	                  	<a href="include/FBox_AddLedger.php?editID=-3" rel="Facebox"><button class="btn btn-primary btn-xs">Edit</button></a>
	                  	                  	
	                  </td>
	                </tr><tr role="row" class="even">
	                  <td class="sorting_1">Credit Sales</td>
	                  <td>Credit Sales</td>
	                  <td class="text-right">0.00</td>
	                  
	                  <td>
	                  	                  	<a href="include/FBox_AddLedger.php?editID=-111" rel="Facebox"><button class="btn btn-primary btn-xs">Edit</button></a>
	                  	                  	
	                  </td>
	                </tr><tr role="row" class="odd">
	                  <td class="sorting_1">Development Fee</td>
	                  <td>Fee Received</td>
	                  <td class="text-right">0.00</td>
	                  
	                  <td>
	                  	                  	
	                  </td>
	                </tr><tr role="row" class="even">
	                  <td class="sorting_1">Donation</td>
	                  <td>Indirect Income</td>
	                  <td class="text-right">0.00</td>
	                  
	                  <td>
	                  	                  	<a href="include/FBox_AddLedger.php?editID=18" rel="Facebox"><button class="btn btn-primary btn-xs">Edit</button></a>
	                  	                  	
	                  </td>
	                </tr></tbody>
                <tfoot>
                <tr><th rowspan="1" colspan="1">Ledger Name</th><th rowspan="1" colspan="1">Under Group</th><th colspan="2" rowspan="1">
                  	<span style="color:green">Opening Balance Diff : 0</span>                  </th></tr>
                
                </tfoot>
              </table></div></div><div class="row"><div class="col-sm-5"><div class="dataTables_info" id="example1_info" role="status" aria-live="polite">Showing 1 to 10 of 22 entries</div></div><div class="col-sm-7"><div class="dataTables_paginate paging_simple_numbers" id="example1_paginate"><ul class="pagination"><li class="paginate_button previous disabled" id="example1_previous"><a href="#" aria-controls="example1" data-dt-idx="0" tabindex="0">Previous</a></li><li class="paginate_button active"><a href="#" aria-controls="example1" data-dt-idx="1" tabindex="0">1</a></li><li class="paginate_button "><a href="#" aria-controls="example1" data-dt-idx="2" tabindex="0">2</a></li><li class="paginate_button "><a href="#" aria-controls="example1" data-dt-idx="3" tabindex="0">3</a></li><li class="paginate_button next" id="example1_next"><a href="#" aria-controls="example1" data-dt-idx="4" tabindex="0">Next</a></li></ul></div></div></div></div>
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