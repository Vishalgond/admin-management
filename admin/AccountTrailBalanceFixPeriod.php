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
</script>
<!-- Main content -->
  <!-- Main content for Table -->
	<br>
<b>Warning</b>:  include_once(function/getBalanceOfPeriod.php): Failed to open stream: No such file or directory in <b>/home3/ggsicc/montessorischool.org.in/admin/include/AccountTrailBalanceFixPeriod.php</b> on line <b>8</b><br>
<br>
<b>Warning</b>:  include_once(): Failed opening 'function/getBalanceOfPeriod.php' for inclusion (include_path='.:/opt/cpanel/ea-php82/root/usr/share/pear') in <b>/home3/ggsicc/montessorischool.org.in/admin/include/AccountTrailBalanceFixPeriod.php</b> on line <b>8</b><br>
    <section class="">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
          	<form method="post">
          		<table class="table table-bordered table-striped">
          			<tbody>
          				<tr>
	          				<th>Trail Balance Session</th>
	          				<th>From</th>
							<td><div class="input-group date">
	          					<div class="input-group-addon">
				                    <i class="fa fa-calendar"></i>
				                  </div>
				                  <input required="" class="form-control datepicker-example" type="date" value="2024-04-01" name="fromDate">
				                </div>
	          				</td>
	          				<th>To</th>
							<td><div class="input-group date">
	          					<div class="input-group-addon">
				                    <i class="fa fa-calendar"></i>
				                  </div>
				                  <input required="" class="form-control datepicker-example" type="date" value="2025-03-31" name="toDate">
				                </div>
	          				</td>
	          				<td><button type="submit" class="btn btn-primary btn-md">Show</button></td>
	          			</tr>	
          			</tbody>
          		</table>
          	</form>
    	  </div>
    	</div>
      </div>
    </section>
         

<!-- DataTables -->
<script src="bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
<script src="bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
<!-- page script for Table-->

</div>

<?php include('./footer.php'); ?>