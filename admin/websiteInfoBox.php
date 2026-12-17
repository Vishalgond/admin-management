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
    <link rel="stylesheet" href="../bower_components/bootstrap/dist/css/bootstrap.min.css">
    <script src="../bower_components/jquery/dist/jquery.min.js"></script>





    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">

                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <h3 style="color:red">Edit Slider Below Box Text</h3>
                        <table style="width: 100%" class="table table-stripped">
                            <tbody>
                                <tr>
                                    <th>Title</th>
                                    <th>Detail</th>
                                    <th>Action</th>
                                </tr>
                                <tr>
                                    <th></th>
                                    <td></td>
                                    <td><a href="index.php?opt=websiteInfoBox&amp;editBox=slider_below_box_1" class="btn btn-sm btn-danger">Edit</a></td>
                                </tr>
                                <tr>
                                    <th></th>
                                    <td></td>
                                    <td><a href="index.php?opt=websiteInfoBox&amp;editBox=slider_below_box_2" class="btn btn-sm btn-danger">Edit</a></td>
                                </tr>
                                <tr>
                                    <th></th>
                                    <td></td>
                                    <td><a href="index.php?opt=websiteInfoBox&amp;editBox=slider_below_box_3" class="btn btn-sm btn-danger">Edit</a></td>
                                </tr>
                                <tr>
                                    <th></th>
                                    <td></td>
                                    <td><a href="index.php?opt=websiteInfoBox&amp;editBox=slider_below_box_4" class="btn btn-sm btn-danger">Edit</a></td>
                                </tr>
                            </tbody>
                        </table>

                    </div>
                </div>
            </div>
        </div>
        <!-- DataTables -->

        <!-- page script for Table-->

        <script>
            function readURL(input) {

                if (input.files && input.files[0]) {
                    var reader = new FileReader();

                    reader.onload = function(e) {
                        $('#blah')
                            .attr('src', e.target.result)
                            .width(350);
                    };

                    reader.readAsDataURL(input.files[0]);
                } else {
                    $('#blah').attr('src', "");
                }
            }

            function updateFee() {
                var fee = $("#course").find(':selected').attr('fee');
                $("#fee").val(fee);
            }
        </script>
    </section>
</div>

<?php include './footer.php'; ?>