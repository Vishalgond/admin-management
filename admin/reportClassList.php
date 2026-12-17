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
    <link rel="stylesheet" type="text/css" href="https://maucomputers.com/SMS/admin/plugins/facebox/facebox.css">
    <script language="javascript" src="https://maucomputers.com/SMS/admin/plugins/facebox/facebox.js"></script>
    <script language="javascript">
        $(document).ready(function() {
            $('a[rel*=facebox]').facebox();
        })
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
                                    <td> <select name="session" class="form-control">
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
                                            <option value="1" selected="">Nursery</option>
                                            <option value="3">UKG</option>
                                        </select></td>
                                    <th>Section</th>
                                    <td><select name="section" class="form-control">
                                            <option value="1" selected="">A</option>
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
                    <div class="box-header">
                        <h3 class="box-title"><br>Class List


                        </h3>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <div id="example1_wrapper" class="dataTables_wrapper form-inline dt-bootstrap">
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="dataTables_length" id="example1_length"><label>Show <select name="example1_length" aria-controls="example1" class="form-control input-sm">
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                            </select> entries</label></div>
                                </div>
                                <div class="col-sm-6">
                                    <div id="example1_filter" class="dataTables_filter"><label>Search:<input type="search" class="form-control input-sm" placeholder="" aria-controls="example1"></label></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <table id="example1" class="table table-bordered table-striped dataTable" role="grid" aria-describedby="example1_info">
                                        <thead>
                                            <tr role="row">
                                                <th class="sorting_asc" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-sort="ascending" aria-label="Name: activate to sort column descending" style="width: 69.0312px;">Name</th>
                                                <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Father Name: activate to sort column ascending" style="width: 79.8594px;">Father Name</th>
                                                <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Mobile: activate to sort column ascending" style="width: 48.3281px;">Mobile</th>
                                                <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Class: activate to sort column ascending" style="width: 32.5312px;">Class</th>
                                                <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Section: activate to sort column ascending" style="width: 47.1719px;">Section</th>
                                                <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="Gender: activate to sort column ascending" style="width: 45.75px;">Gender</th>
                                                <th class="sorting" tabindex="0" aria-controls="example1" rowspan="1" colspan="1" aria-label="View: activate to sort column ascending" style="width: 30.3281px;">View</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr role="row" class="odd">
                                                <td class="sorting_1">kamlesh kumar</td>
                                                <td>RAHUL YADAV</td>
                                                <td>9450333733</td>
                                                <td>Nursery</td>
                                                <td>A</td>
                                                <td>M</td>
                                                <td>
                                                    <a href="include/FBox_ViewStudent.php?editID=1&amp;className=Nursery&amp;sectionName=A" rel="Facebox"> <button type="button" class="btn btn-primary btn-xs">View</button></a>
                                                </td>

                                            </tr>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th rowspan="1" colspan="1">Name</th>
                                                <th rowspan="1" colspan="1">Father Name</th>
                                                <th rowspan="1" colspan="1">Mobile</th>
                                                <th rowspan="1" colspan="1">Class</th>
                                                <th rowspan="1" colspan="1">Section</th>
                                                <th rowspan="1" colspan="1">Gender</th>
                                                <th rowspan="1" colspan="1">View</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-5">
                                    <div class="dataTables_info" id="example1_info" role="status" aria-live="polite">Showing 1 to 1 of 1 entries</div>
                                </div>
                                <div class="col-sm-7">
                                    <div class="dataTables_paginate paging_simple_numbers" id="example1_paginate">
                                        <ul class="pagination">
                                            <li class="paginate_button previous disabled" id="example1_previous"><a href="#" aria-controls="example1" data-dt-idx="0" tabindex="0">Previous</a></li>
                                            <li class="paginate_button active"><a href="#" aria-controls="example1" data-dt-idx="1" tabindex="0">1</a></li>
                                            <li class="paginate_button next disabled" id="example1_next"><a href="#" aria-controls="example1" data-dt-idx="2" tabindex="0">Next</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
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
        $(function() {
            $('#example1').DataTable()
            $('#example2').DataTable({
                'paging': true,
                'lengthChange': false,
                'searching': false,
                'ordering': true,
                'info': true,
                'autoWidth': false
            })
        })
    </script>
</div>


<?php include('./footer.php'); ?>