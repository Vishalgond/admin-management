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

	<section class="">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
          	<form method="post" action="index.php?opt=masterPrintAdmitCard">
          		<table class="table table-bordered table-striped">
          			<tbody>
          				<tr>
          						          				<th>Exam </th>
	          				<td><select name="examname" class="form-control"></select></td>
	          				<th>Class</th>
	          				<td><select name="class" class="form-control"><option value="14">10th</option><option value="4">1st</option><option value="5">2nd</option><option value="6">3rd</option><option value="7">4th</option><option value="8">5th</option><option value="9">6th</option><option value="10">7th</option><option value="11">8th</option><option value="13">9th</option><option value="2">LKG</option><option value="1" selected="">Nursery</option><option value="3">UKG</option></select></td>
	          				<th>Section</th>
	          				<td><select name="section" class="form-control"><option value="1" selected="">A</option><option value="2">B</option><option value="3">C</option></select></td>
	          			</tr>
	          			<tr>
	          				<th>Start From</th>
	          					          				<td><input type="Date" name="startDate" class="form-control" required="" value="2025-02-28"></td>
	          				<th>To</th>
	          				<td><input type="Date" name="endDate" required="" class="form-control" value="2025-02-28"></td>	
	          				<td><input type="text" name="admitCardHeading1" required="" class="form-control" value="1st Meeting" placeholder="Timetable Title 1"></td>	
	          				<td><input type="text" name="admitCardHeading2" required="" class="form-control" value="2nd Meeting" placeholder="Timetable Title 2"></td>	
	          				
	          				
	          			</tr>
	          			 <tr><td colspan="4">
	          				<input type="text" value="No Entry without admit card. Please come in proper school dress" name="additoinalText" required="" placeholder="Additinal Instruction for Exam (निर्देश यहाँ टाइप करें)" class="form-control">
	          			</td>
	          			<td> Admit Card Title 
				              	 <select name="set_admit_card_title" id="set_admit_card_title" onchange="set_admit_card()">

	<option value="latterHead.jpg">Large Format</option>
	
	<option value="latterHead_small.jpg">Small Format</option>
	
	

	
</select> 


<script>
	function set_admit_card(){
	
		var result=$("#set_admit_card_title").find(":selected").val();
		$.ajax({
			url:"include/resultBackend.php",
			type:"post",
			data:{action:'set_admit_card_title',value:result},
			success:function(data,status){
			
			}
			});
		}
	
</script>
</td>
	          			<td colspan="1"><button type="submit" class="btn btn-primary btn-md form-control" name="searchFilter">FILTER</button></td>
	          			</tr>
	          			
          			</tbody>
          		</table>
          	</form>
    	  </div>
    	</div>
      </div>
    </section>
        

<script>
	function checkAll(ele) {
     var checkboxes = document.getElementsByTagName('input');
     if (ele.checked) {
         for (var i = 0; i < checkboxes.length; i++) {
             if (checkboxes[i].type == 'checkbox') {
                 checkboxes[i].checked = true;
             }
         }
     } else {
         for (var i = 0; i < checkboxes.length; i++) {
             console.log(i)
             if (checkboxes[i].type == 'checkbox') {
                 checkboxes[i].checked = false;
             }
         }
     }
 }

	function changeAdmitCardFormat(){
	
	var result=$("#newFormat").is(':checked');
		$.ajax({
			url:"include/resultBackend.php",
			type:"post",
			data:{action:'set_admit_card_format',value:result},
			success:function(data,status){
				
			}
		});
	}
</script></div>


<?php include('./footer.php'); ?>