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
             
              <form method="post">
              	<a href="index.php?opt=makeTC_ByID" class="btn btn-primary btn-sm">Select Student for TC</a>
              	<input type="text" name="search" placeholder="name search"><input type="submit" class="btn btn-danger btn-xs" value="Search Name">
              	SET TC Title 
              	 <select name="set_tc_title" id="set_tc_title" onchange="set_tc()">

	<option value="latterHead.jpg">Large Format</option>
	
	<option value="latterHead_small.jpg">Small Format</option>
	
	

	
</select> 


<script>
	function set_tc(){
	
		var result=$("#set_tc_title").find(":selected").val();
		$.ajax({
			url:"include/resultBackend.php",
			type:"post",
			data:{action:'set_tc_title',value:result},
			success:function(data,status){
			
			}
			});
		}
	
</script>
              	</form>
            </div>
            <!-- /.box-header -->
             <div class="box-body">
             <h3>Search name to check TC</h3>            </div>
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