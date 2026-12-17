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
		            <!-- /.box-header -->
		             <div class="box-body">
		            		             	
		             <form method="post">
		             	<table>
		             		<tbody><tr>
		             			<th>SMS Templates Title</th>
		             			<td><input type="text" maxlength="100" required="" name="smsTitle"></td>
		             		</tr>
		             		<tr>
		             			<th>SMS Template Message</th>
		             			<td><textarea rows="4" cols="50" maxlength="500" name="message" required=""></textarea></td>
		             		</tr>
		             		<tr>
		             			<th></th>
		             			<td><input type="submit" value="Save  SMS Templates"></td>
		             		</tr>
		             		<tr><th>SMS Code Rule</th>
		             			<td>
		             				<b>Student's Name : </b>#name# <br>
		             				<b>Father's Name : </b>#father# <br>
		             				<b>Mother's Name : </b>#mother# <br>
		             				<b>Mobile No. : </b>#mobile# <br>
		             				<b>Current Date : </b>#date#<br>
		             				<b>1st Text: </b>#text#<br>
		             				<b>2nd Text: </b>#text1#<br>
		             				<b>3rd Text: </b>#text2#<br>
		             				<b>4th Text: </b>#text3#<br>
		             				<b>5th Text: </b>#text4#<br>
		             				<b>6th Text: </b>#text5#<br>
		             				<b>7th Text: </b>#text6#<br>
		             				<b>8th Text: </b>#text7#<br>
		             				
		             				
		             			</td></tr>
		             		<tr><td colspan="2"><a href="index.php?opt=SMSTempListDLT" class="btn btn-success">Template List</a></td></tr>
		             	</tbody></table>
		             </form>
		              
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