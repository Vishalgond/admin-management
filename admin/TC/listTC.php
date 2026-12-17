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
  	
	
	<form method="post">
  		<table class="table table-bordered table-striped">
  			<tbody>
  				<tr>
      				<th>Issued in Session : </th>
      				<td></td>
      				<td><select name="sessionID" class="form-control"><option value="All">All</option><option value="1">2022-23</option><option value="2">2023-24</option><option value="3" selected="">2024-25</option><option value="4">2025-26</option></select></td>
      				<td><button type="submit" class="btn btn-primary btn-md" name="filter">FILTER</button></td>
      			</tr>	
  			</tbody>
  		</table>
  	</form>
  	    </div>


<?php include('./footer.php'); ?>