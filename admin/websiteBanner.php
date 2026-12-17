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
            Website Banner Manager
            <small> Website Item</small>
        </h1>
    </section>

    <!-- Main content -->
    <section class="contentpc">
        <div class="row">
            <div class="col-sm-12">
                <!-- Horizontal Form -->
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title">Home Page Content <a href="index.php?opt=websiteBannerAddNew" class="btn btn-success btn-md">Add New Image</a> <a href="index.php?opt=websiteBannerEdit" class="btn btn-danger btn-md">Edit / Delete Banner</a> </h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form class="form-horizontal" method="post" enctype="multipart/form-data">
                        <table style="width:100%" class="table table-stripped">
                            <tbody>
                                <tr>
                                    <th>Website Landing Banner</th>
                                    <td><select name="landingBanner" class="form-control">
                                            <option value="1716574321.jpg">1716574321.jpg</option>
                                            <option value="1716574328.jpg">1716574328.jpg</option>
                                            <option value="1716574340.jpg">1716574340.jpg</option>
                                            <option value="b1.jpg" selected="">b1.jpg</option>
                                            <option value="b2.jpg">b2.jpg</option>
                                            <option value="b3.jpg">b3.jpg</option>
                                            <option value="banner.jpg">banner.jpg</option>
                                        </select></td>
                                </tr>
                                <tr>
                                    <th>Title Banner</th>
                                    <td><select name="banner" class="form-control">
                                            <option value="1716574321.jpg">1716574321.jpg</option>
                                            <option value="1716574328.jpg">1716574328.jpg</option>
                                            <option value="1716574340.jpg">1716574340.jpg</option>
                                            <option value="b1.jpg">b1.jpg</option>
                                            <option value="b2.jpg">b2.jpg</option>
                                            <option value="b3.jpg">b3.jpg</option>
                                            <option value="banner.jpg" selected="">banner.jpg</option>
                                        </select></td>
                                </tr>
                                <tr>
                                    <th>Banner 1</th>
                                    <td><select name="banner1" class="form-control">
                                            <option value="1716574321.jpg">1716574321.jpg</option>
                                            <option value="1716574328.jpg">1716574328.jpg</option>
                                            <option value="1716574340.jpg">1716574340.jpg</option>
                                            <option value="b1.jpg" selected="">b1.jpg</option>
                                            <option value="b2.jpg">b2.jpg</option>
                                            <option value="b3.jpg">b3.jpg</option>
                                            <option value="banner.jpg">banner.jpg</option>
                                        </select></td>
                                </tr>
                                <tr>
                                    <th>Banner 2</th>
                                    <td><select name="banner2" class="form-control">
                                            <option value="1716574321.jpg">1716574321.jpg</option>
                                            <option value="1716574328.jpg">1716574328.jpg</option>
                                            <option value="1716574340.jpg">1716574340.jpg</option>
                                            <option value="b1.jpg">b1.jpg</option>
                                            <option value="b2.jpg" selected="">b2.jpg</option>
                                            <option value="b3.jpg">b3.jpg</option>
                                            <option value="banner.jpg">banner.jpg</option>
                                        </select></td>
                                </tr>
                                <tr>
                                    <th>Banner 3</th>
                                    <td><select name="banner3" class="form-control">
                                            <option value="1716574321.jpg">1716574321.jpg</option>
                                            <option value="1716574328.jpg">1716574328.jpg</option>
                                            <option value="1716574340.jpg">1716574340.jpg</option>
                                            <option value="b1.jpg">b1.jpg</option>
                                            <option value="b2.jpg">b2.jpg</option>
                                            <option value="b3.jpg" selected="">b3.jpg</option>
                                            <option value="banner.jpg">banner.jpg</option>
                                        </select></td>
                                </tr>
                                <tr>
                                    <th>Banner 4</th>
                                    <td><select name="banner4" class="form-control">
                                            <option value="1716574321.jpg">1716574321.jpg</option>
                                            <option value="1716574328.jpg">1716574328.jpg</option>
                                            <option value="1716574340.jpg">1716574340.jpg</option>
                                            <option value="b1.jpg" selected="">b1.jpg</option>
                                            <option value="b2.jpg">b2.jpg</option>
                                            <option value="b3.jpg">b3.jpg</option>
                                            <option value="banner.jpg">banner.jpg</option>
                                        </select></td>
                                </tr>
                                <tr>
                                    <th>Banner 5</th>
                                    <td><select name="banner5" class="form-control">
                                            <option value="1716574321.jpg">1716574321.jpg</option>
                                            <option value="1716574328.jpg">1716574328.jpg</option>
                                            <option value="1716574340.jpg">1716574340.jpg</option>
                                            <option value="b1.jpg">b1.jpg</option>
                                            <option value="b2.jpg" selected="">b2.jpg</option>
                                            <option value="b3.jpg">b3.jpg</option>
                                            <option value="banner.jpg">banner.jpg</option>
                                        </select></td>
                                </tr>
                                <tr>
                                    <th><input type="checkbox" required="" name="changeBanner"> Confirm.. I want to change the BANNER</th>
                                    <td><input type="submit" value="Update Counter Details" class="btn btn-danger"></td>
                                </tr>

                            </tbody>
                        </table>


                    </form>
                    <table style="width:100%" class="table table-stripped" border="1">
                        <tbody>
                            <tr>
                                <td><b>1716574321.jpg</b><br><img src="../images/bannerImage/1716574321.jpg" style="width:100%"></td>
                                <td><b>1716574328.jpg</b><br><img src="../images/bannerImage/1716574328.jpg" style="width:100%"></td>
                                <td><b>1716574340.jpg</b><br><img src="../images/bannerImage/1716574340.jpg" style="width:100%"></td>
                                <td><b>b1.jpg</b><br><img src="../images/bannerImage/b1.jpg" style="width:100%"></td>
                            </tr>
                            <tr>
                                <td><b>b2.jpg</b><br><img src="../images/bannerImage/b2.jpg" style="width:100%"></td>
                                <td><b>b3.jpg</b><br><img src="../images/bannerImage/b3.jpg" style="width:100%"></td>
                                <td><b>banner.jpg</b><br><img src="../images/bannerImage/banner.jpg" style="width:100%"></td>
                            </tr>
                        </tbody>
                    </table>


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