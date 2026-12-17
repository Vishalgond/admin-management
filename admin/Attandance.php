<?php include './header.php'; ?>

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
    <link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
    <script src="https://gitcdn.github.io/bootstrap-toggle/2.2.2/js/bootstrap-toggle.min.js"></script>
    <section class="content-header">
        <form action="index.php">
            <input type="hidden" name="opt" value="attandanceRegisterMakeAttandance">
            Attendance Register for Date : <input type="date" name="date" value="2025-02-27" required=""> <input type="submit" value="Change Date" class="btn btn-xs btn-warning">
        </form>





    </section>
    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-sm-12">
                <!-- Horizontal Form -->
                <div class="box box-primary">
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form role="form" method="post" enctype="multipart/form-data" action="index.php?opt=attandanceRegisterMakeAttandance&amp;date=2025-02-27">
                        <div class="box-body">
                            Class : <select name="class" class="">
                                <option value="14">10th</option>
                                <option value="4">1st</option>
                                <option value="5">2nd</option>
                                <option value="6">3rd</option>
                                <option value="7">4th</option>
                                <option value="8">5th</option>
                                <option value="9">6th</option>
                                <option value="10">7th</option>
                                <option value="11">8th</option>
                                <option value="13">9th</option>
                                <option value="2">LKG</option>
                                <option value="1" selected="">Nursery</option>
                                <option value="3">UKG</option>
                            </select> Section : <select name="section" class="">
                                <option value="1" selected="">A</option>
                                <option value="2">B</option>
                                <option value="3">C</option>
                            </select> <input type="submit" value="Select Class" class="btn btn-success btn-sm">
                        </div>

                    </form>
                    <form method="post">
                        <input type="hidden" value="1" name="class">
                        <input type="hidden" value="1" name="section">
                        <!--
	            	<input type="checkbox" checked data-toggle="toggle" data-on="Hello<br>World" data-off="Goodbye<br>World" name="hello" value="hi">
	            	-->
                        <table id="example1" class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <th>Sr</th>
                                    <th>Roll No</th>
                                    <th>Photo</th>
                                    <th>Name</th>
                                    <th>Status</th>
                                </tr>
                                <tr>
                                    <th colspan="2">
                                        <input type="checkbox" name="sendP" checked="">Send Present<br>
                                        <input type="checkbox" name="sendA" checked="">Send Absent

                                    </th>
                                    <th>
                                        No SMS Balance<br>No Whatsapp Balance</th>
                                    <th><input type="submit" value="Save attendance" class="btn btn-primary" name="attendance"> </th>
                                </tr>
                            </tbody>
                        </table>
                    </form>
                    <!-- /.box-body -->

                </div>
            </div>
        </div>
    </section>
</div>

<?php include './footer.php'; ?>