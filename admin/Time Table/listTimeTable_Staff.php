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
    <form method="post">
        <table class="table table-bordered table-striped">
            <tbody>
                <tr>
                    <th>Session</th>
                    <td><select name="sessionID" class="form-control">
                            <option value="1">2022-23</option>
                            <option value="2">2023-24</option>
                            <option value="3" selected="">2024-25</option>
                            <option value="4">2025-26</option>
                        </select></td>
                    <th>Class</th>
                    <td><select name="staffID" class="form-control"></select></td>
                    <td><button type="submit" class="btn btn-primary btn-md">FILTER</button></td>
                </tr>
            </tbody>
        </table>
    </form>
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">

                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Period</th>
                                    <td class="text-center">Monday</td>
                                    <td class="text-center">Tuesday</td>
                                    <td class="text-center">Wednesday</td>
                                    <td class="text-center">Thursday</td>
                                    <td class="text-center">Friday</td>
                                    <td class="text-center">Saturday</td>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>Period</th>
                                    <td class="text-center">Monday</td>
                                    <td class="text-center">Tuesday</td>
                                    <td class="text-center">Wednesday</td>
                                    <td class="text-center">Thursday</td>
                                    <td class="text-center">Friday</td>
                                    <td class="text-center">Saturday</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- DataTables -->
        <script src="bower_components/datatables.net/js/jquery.dataTables.min.js"></script>
        <script src="bower_components/datatables.net-bs/js/dataTables.bootstrap.min.js"></script>
    </section>

</div>

<?php include('./footer.php'); ?>