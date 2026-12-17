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
              <h3 class="box-title">Exam Mark for Class : </h3> 
			                <form method="post" style="display:inline">
              	<select name="class" class=""><option value="14">10th</option><option value="4">1st</option><option value="5">2nd</option><option value="6">3rd</option><option value="7">4th</option><option value="8">5th</option><option value="9">6th</option><option value="10">7th</option><option value="11">8th</option><option value="13">9th</option><option value="2">LKG</option><option value="1" selected="">Nursery</option><option value="3">UKG</option></select>&nbsp;&nbsp;
              	Section : <select name="section" class=""><option value="1" selected="">A</option><option value="2">B</option><option value="3">C</option></select>&nbsp;&nbsp;
              	Exam : <select name="examname" class=""></select>&nbsp;&nbsp;
              	<input type="submit" class="btn btn-xs btn-primary" name="submit" value="Show Detail">
              	              	<select name="result_format" id="result_format" onchange="updateResultFormat()">
              		<option value="1">Format 1</option>
              		<option value="1" selected="">Format 2</option>
              		<option value="1">Format 3</option>
              	</select> 
              	<select name="set_result_title" id="set_result_title" onchange="updateResultTitle()">

	<option value="latterHead.jpg">Large Format</option>
	
	<option value="latterHead_small.jpg">Small Format</option>
	
	

	
</select> 


<script>
	function updateResultTitle(){
		var result=$("#set_result_title").find(":selected").val();
		$.ajax({
			url:"include/resultBackend.php",
			type:"post",
			data:{action:'set_result_title',value:result},
			success:function(data,status){
				
			}
		});
	}
</script>
              	<small style="color:red">Absent Code : 000 || Medical Leave Code : 0000</small>
              </form>
              
             
            </div>
            <!-- /.box-header -->
             <div class="box-body">
             	            </div>
          </div>
       </div>
    </div>
</section>  
<script>
function select1(){
	if($('#selectAll:checkbox:checked').length > 0){
		$('.checksms').attr('checked','checked');
	} else {
		$('.checksms').removeAttr('checked');
	}
}	
</script>
<!-- DataTables -->
<script src="bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<script>
	function updateResultFormat(){
		var result=$("#result_format").find(":selected").text();
		$.ajax({
			url:"include/resultBackend.php",
			type:"post",
			data:{action:'set_monthly_result_format',value:result},
			success:function(data,status){
				
			}
		});
	}


</script>
</div>


<?php include('./footer.php'); ?>