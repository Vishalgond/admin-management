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

    <script src="https://cdn.ckeditor.com/4.10.1/standard/ckeditor.js"></script>
    <section class="content-header">
        <h1>
            Website Theme Manager
            <small> Select Website Display</small>
        </h1>

    </section>

    <!-- Main content -->
    <section class="contentpc">
        <div class="row">
            <div class="col-sm-12">
                <!-- Horizontal Form -->
                <div class="box box-info">

                    <!-- /.box-header -->
                    <!-- form start -->
                    <form class="form-horizontal" method="post" enctype="multipart/form-data">
                        <div class="box-body">

                            <table style="width:100%;border-collapse: collapse" border="2">
                                <tbody>
                                    <tr>
                                        <td><input type="radio" name="selecttheme" value="0"> Select Theme 0</td>
                                        <td><img src="../0_files/preview.jpg" style="max-height:200px"></td>
                                    </tr>
                                    <tr>
                                        <td><input type="radio" name="selecttheme" value="1" checked=""> Select Theme 1</td>
                                        <td><img src="../1_files/preview.jpg" style="max-height:200px"></td>
                                    </tr>
                                    <tr>
                                        <td><input type="radio" name="selecttheme" value="2"> Select Theme 2</td>
                                        <td><img src="../2_files/preview.jpg" style="max-height:200px"></td>
                                    </tr>
                                </tbody>
                            </table>

                        </div>
                        <!-- /.box-body -->
                        <div class="box-footer">
                            <input type="submit" value="Update" class="btn btn-success ">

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


    <script>
        CKEDITOR.replace("textContent");
    </script>
</div>

<?php include './footer.php'; ?>