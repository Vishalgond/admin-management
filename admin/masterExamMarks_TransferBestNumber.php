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
          	 
          	 <h3 class="box-title">Best of 2 Exam Number : Session 2024-25 </h3> 
            <div class="box-header">
            	
             
              <form method="post" style="display:inline">
              	Class : <select name="class" class=""><option value="14">10th</option><option value="4">1st</option><option value="5">2nd</option><option value="6">3rd</option><option value="7">4th</option><option value="8">5th</option><option value="9">6th</option><option value="10">7th</option><option value="11">8th</option><option value="13">9th</option><option value="2">LKG</option><option value="1" selected="">Nursery</option><option value="3">UKG</option></select>&nbsp;&nbsp;
              	Section : <select name="section" class=""><option value="1" selected="">A</option><option value="2">B</option><option value="3">C</option></select>&nbsp;&nbsp;
              	From Exam 1 <select name="examname1" class=""></select>&nbsp;&nbsp;
              	Exam 2 <select name="examname2" class=""></select>&nbsp;&nbsp;
              	To Exam 3<select name="examname3" class=""></select>&nbsp;&nbsp;
              	<input type="submit" class="btn btn-xs btn-primary" name="submit" value="Check Marking System">
              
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