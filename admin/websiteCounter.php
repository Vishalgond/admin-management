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
            Edit Counter Items
            <small> Website Setting</small>
        </h1>
    </section>

    <!-- Main content -->
    <section class="contentpc">
        <div class="row">
            <div class="col-sm-12">
                <!-- Horizontal Form -->
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title">Home Page Content</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form class="form-horizontal" method="post" enctype="multipart/form-data">
                        <table style="width:100%" class="table table-stripped">
                            <tbody>
                                <tr>
                                    <th>Title 1</th>
                                    <td><input type="text" name="title1" class="form-control" required="" size="100" placeholder="1st Counter Title" value="1000+ (10+2) STUDENTS"></td>
                                    <th>Count 1</th>
                                    <td><input type="number" step="1" class="form-control" name="count1" required="" placeholder="1st Counter Value" size="100" value="1000"></td>
                                </tr>
                                <tr>
                                    <th>Title 2</th>
                                    <td><input type="text" name="title2" class="form-control" required="" size="100" placeholder="2nd Counter Title" value="INTER SCHOOL AWARDS"></td>
                                    <th>Count 2</th>
                                    <td><input type="number" step="1" class="form-control" name="count2" required="" placeholder="2nd Counter Value" size="100" value="24"></td>
                                </tr>
                                <tr>
                                    <th>Title 3</th>
                                    <td><input type="text" name="title3" class="form-control" required="" size="100" placeholder="3rd Counter Title" value="QUALIFIED TEACHERS"></td>
                                    <th>Count 3</th>
                                    <td><input type="number" step="1" class="form-control" name="count3" required="" placeholder="3rd Counter Value" size="100" value="40"></td>
                                </tr>
                                <tr>
                                    <th>Title 4</th>
                                    <td><input type="text" name="title4" class="form-control" required="" size="100" placeholder="4th Counter Title" value="STUDENTS"></td>
                                    <th>Count 4</th>
                                    <td><input type="number" step="1" class="form-control" name="count4" required="" placeholder="4th Counter Value" size="100" value="4350"></td>
                                </tr>
                                <tr>
                                    <th colspan="2"><input type="checkbox" required="" name="changeCounter"> Confirm.. I want to change the counter details </th>
                                    <td colspan="2"><input type="submit" value="Update Counter Details" class="btn btn-danger"></td>
                                </tr>
                            </tbody>
                        </table>


                    </form>
                </div>
                <!-- /.box -->

            </div>
            <!--/.col (right) -->
        </div>
        <!-- /.row -->
    </section>


    <script>
        CKEDITOR.replace("textContent");
    </script>
</div>

<?php include './footer.php'; ?>