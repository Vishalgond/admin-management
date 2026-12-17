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

<section class="">
  <div class="row">
    <div class="col-xs-12">
      <div class="box">
      	<form method="post">
      		<table class="table table-bordered table-striped">
      			<tbody>
      				<tr>
      					<th colspan="2">Session :
	          						          					 <select name="sessionID" class=""><option value="1">2022-23</option><option value="2">2023-24</option><option value="3" selected="">2024-25</option><option value="4">2025-26</option></select>	          				</th>
      					<th colspan="2">Class :
          					<select name="classID" class=""><option value="14">10th</option><option value="4">1st</option><option value="5">2nd</option><option value="6">3rd</option><option value="7">4th</option><option value="8">5th</option><option value="9">6th</option><option value="10">7th</option><option value="11">8th</option><option value="13">9th</option><option value="2">LKG</option><option value="1" selected="">Nursery</option><option value="3">UKG</option></select>          					&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Section :
          					<select name="sectionID" class=""><option value="1" selected="">A</option><option value="2">B</option><option value="3">C</option></select>      					</th>
      					<th class="text-right">Start Date</th>
          				<td><div class="input-group date">
			                  <div class="input-group-addon">
			                    <i class="fa fa-calendar"></i>
			                  </div>
			                  <input required="" class="form-control datepicker-example" type="date" value="2025-02-01" name="fromDate">
			                </div>
						</td>
          				<th>End Date</th>
          				<td><div class="input-group date">
          					<div class="input-group-addon">
			                    <i class="fa fa-calendar"></i>
			                </div>
			                  <input required="" class="form-control datepicker-example" type="date" value="2025-02-28" name="toDate">
			                </div>
          				</td>
          				<td><button type="submit" name="filter" class="btn btn-primary btn-md">SHOW</button></td>
          			</tr>	
      			</tbody>
      		</table>
      	</form>
	  </div>
	</div>
  </div>
</section>
</div>

<?php include('./footer.php'); ?>