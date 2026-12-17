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
    <section class="">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <form method="post">
                        <table class="table table-bordered table-striped">
                            <tbody>
                                <tr>
                                    <th>Session</th>
                                    <td><select name="session" class="form-control">
                                            <option value="1">2022-23</option>
                                            <option value="2">2023-24</option>
                                            <option value="3" selected="">2024-25</option>
                                            <option value="4">2025-26</option>
                                        </select></td>
                                    <th>Class</th>
                                    <td><select name="class" class="form-control">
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
                                            <option value="1">Nursery</option>
                                            <option value="3">UKG</option>
                                        </select></td>
                                    <th>Section</th>
                                    <td><select name="section" class="form-control">
                                            <option value="1">A</option>
                                            <option value="2">B</option>
                                            <option value="3">C</option>
                                        </select></td>
                                    <td><button type="submit" class="btn btn-primary btn-md">FILTER</button></td>
                                </tr>
                            </tbody>
                        </table>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <form action="include/printAdmitCardNew.php" target="_blank" method="post">
                        <input type="hidden" name="sessionID" value="3">
                        <div class="box-header">
                            <h3 class="box-title">
                                Make Admit Card
                            </h3>
                        </div>
                        <!-- /.box-header -->
                        <div class="box-body">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>

                                    <tr>
                                        <th>ID</th>
                                        <th>Name</th>
                                        <th>Father Name</th>
                                        <th>Mobile</th>
                                        <th>
                                            <input type="checkbox" name="selectAll" id="selectAll" checked="" onclick="selectMonth()"> Select All
                                        </th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
</div>

<?php include('./footer.php'); ?>