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
	<section class="content-header">
      <h1>
        Enter New BUS / Vehicle Data
        <small> Vehicle Add</small>
      </h1>
    </section>

    <!-- Main content -->
    <section class="contentpc">
      <div class="row">
		<div class="col-sm-12">
          <!-- Horizontal Form -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title"><a href="index.php?opt=masterVehicle" class="btn btn-success btn-xs">List / Edit - BUS / Vehicle</a></h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form class="form-horizontal" method="post" enctype="multipart/form-data">
              <div class="box-body">
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Name</label>

                  <div class="col-sm-10">
                    <input type="text" class="form-control" name="name" maxlength="100" required="" placeholder="BUS / Vehicle Name">
                  </div>
                </div>
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Number </label>

                  <div class="col-sm-10">
                   <input type="text" class="form-control" name="number" maxlength="50" required="" placeholder="Registration Name">
					  
                  </div>
                </div>
				<div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Driver</label>

                  <div class="col-sm-10">
                   <select name="driver" class="form-control"><option value="" selected=""> --- </option></select>	  				
                  </div>
                </div>
				<div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Cunductor</label>

                  <div class="col-sm-10">
                   <select name="cunductor" class="form-control"><option value="" selected=""> --- </option></select>	  				
                  </div>
                </div>
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Total Seat </label>

                  <div class="col-sm-10">
                   <input type="number" min="0" step="1" class="form-control" name="seat" required="" placeholder="Maximum Student">
					  
                  </div>
                </div>

                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">License Date</label>

                  <div class="col-sm-10">
                    <input type="date" class="form-control" name="license_date" placeholder="Maximum Student">
                  </div>
                </div>
                
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">RC Date</label>

                  <div class="col-sm-10">
                    <input type="date" class="form-control" name="rc_date">
                  </div>
                </div>
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Insurance Date</label>

                  <div class="col-sm-10">
                    <input type="date" class="form-control" name="insurance_date">
                  </div>
                </div>
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Pollution Date</label>

                  <div class="col-sm-10">
                    <input type="date" class="form-control" name="pollution_date">
                  </div>
                </div>
                <div class="form-group">
                  <label for="inputEmail3" class="col-sm-2 control-label">Permit Date</label>

                  <div class="col-sm-10">
                    <input type="date" class="form-control" name="permit_date">
                  </div>
                </div>
                
               
				
				
                
              </div>
              <!-- /.box-body -->
              <div class="box-footer">
                <input type="submit" value="Save Vehicle Detail" class="btn btn-success ">
               
              </div>
              <!-- /.box-footer -->
            </form>
          </div>
          <!-- /.box -->
          
        </div>
        <!--/.col (right) -->
      </div>
      <!-- /.row -->
    </section>
</div>

<?php include('./footer.php'); ?>