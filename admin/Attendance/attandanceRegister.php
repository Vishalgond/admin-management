<?php include('./header.php'); ?>

<div class="content-wrapper" style="min-height: 1524.44px;">
  <script language="javascript" type="text/javascript">
    function filter(element) {
      var value = $(element).val();
      var search = '';
      value = (value.toUpperCase());
      $("#theList > li").each(function() {
        if ($(this).text().toUpperCase().search(value) > -1) {
          $(this).show();
        } else {
          $(this).hide();
        }
      });
    }
  </script>

  <section class="content-header">
    <h1>
      Attendance Register
    </h1>


  </section>
  <!-- Main content -->
  <section class="content">
    <div class="row">
      <div class="col-sm-12">
        <!-- Horizontal Form -->
        <div class="box box-info">
          <form method="post">
            <div class="box-header with-border">

              <input type="date" name="currentDate" value="2025-02-28" required="">

              <input type="submit" class="btn btn-success btn-xs" value="Show Attendance Data">

              &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<a href="index.php?opt=attandanceRegisterSetHoliday&amp;date=2025-02-28" class="btn btn-danger">Set Holiday for This Week</a>
            </div>
          </form>
          <div class="box-body">
            <table border="1" style="width: 100%">
              <tbody>
                <tr>
                  <th>Name</th>
                  <th style="text-align:center">25-Feb-2025<br>Tue<br><a href="index.php?opt=attandanceRegisterMakeAttandance&amp;date=2025-02-25" class="btn btn-primary btn-xs">Make Attendance</a></th>
                  <th style="text-align:center">26-Feb-2025<br>Wed<br><a href="index.php?opt=attandanceRegisterMakeAttandance&amp;date=2025-02-26" class="btn btn-primary btn-xs">Make Attendance</a></th>
                  <th style="text-align:center">27-Feb-2025<br>Thu<br><a href="index.php?opt=attandanceRegisterMakeAttandance&amp;date=2025-02-27" class="btn btn-primary btn-xs">Make Attendance</a></th>
                  <th style="text-align:center">28-Feb-2025<br>Fri<br><a href="index.php?opt=attandanceRegisterMakeAttandance&amp;date=2025-02-28" class="btn btn-primary btn-xs">Make Attendance</a></th>
                  <th style="text-align:center">01-Mar-2025<br>Sat<br><a href="index.php?opt=attandanceRegisterMakeAttandance&amp;date=2025-03-01" class="btn btn-primary btn-xs">Make Attendance</a></th>
                  <th style="text-align:center; background:red; color:white">02-Mar-2025<br>Sun<br><a href="index.php?opt=attandanceRegisterMakeAttandance&amp;date=2025-03-02" class="btn btn-primary btn-xs">Make Attendance</a></th>
                  <th style="text-align:center">03-Mar-2025<br>Mon<br><a href="index.php?opt=attandanceRegisterMakeAttandance&amp;date=2025-03-03" class="btn btn-primary btn-xs">Make Attendance</a></th>
                </tr>
              </tbody>
            </table>





          </div>
          <div class="box-footer">
          </div>
        </div>
      </div>
    </div>
  </section>

  <script>
    /*
  $(function () {
    $('#datatable').DataTable()
    $('#example2').DataTable({
      'paging'      : true,
      'lengthChange': false,
      'searching'   : false,
      'ordering'    : true,
      'info'        : true,
      'autoWidth'   : false
    })
  })
  */
  </script>
</div>

<?php include('./footer.php'); ?>