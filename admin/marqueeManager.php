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
    <section class="content-header">
        <h1>
            marquee List
            <small> New / Edit</small>
        </h1>

    </section>

    <!-- Main content -->
    <section class="content">
        <div class="row">
            <div class="col-sm-12">

                <div class="modal" id="myModal">
                    <div class="modal-dialog">
                        <div class="modal-content">

                            <!-- Modal Header -->
                            <div class="modal-header">
                                <h4 class="modal-title">New marquee Detail</h4>
                                <button type="button" class="close" data-dismiss="modal">×</button>
                            </div>

                            <!-- Modal body -->
                            <div class="modal-body">
                                <div class="form-group">
                                    <label>marquee Name</label>
                                    <input type="text" name="" id="name" placeholder="marquee Name" maxlength="150" class="form-control" required="">
                                </div>

                            </div>

                            <!-- Modal footer -->
                            <div class="modal-footer">
                                <button type="button" class="btn btn-success" data-dismiss="modal" onclick="addrecard()">Save</button>
                                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Horizontal Form -->
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title">New marquee</h3>
                        <button type="button" class="btn btn-success btn-xs" data-toggle="modal" data-target="#myModal">
                            Add New
                        </button>
                    </div>
                    <!-- /.box-header -->
                    <div class="x_content" id="record_contant"> <input type="text" id="myInput" onkeyup="myFunction()" placeholder="Search for names.." class="form-control"><br>
                        <table id="datatable" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>Sr</th>
                                    <th>marquee Name</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>1</td>
                                    <td>Wishing you a very Happy &amp; Prosperous year 2020</td>
                                    <td>
                                        <button onclick="EditUser(8)" class="btn btn-primary">Edit</button>
                                        <button onclick="DeleteUser(8)" class="btn btn-danger">Del</button>
                                    </td>

                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <!-- /.box-body -->
            </div>
            <!-- /.box -->
        </div>
        <!--/.col (right) -->
    </section>
</div>

<?php include './footer.php'; ?>