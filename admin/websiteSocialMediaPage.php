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
            Social Media Page Manager
            <small> Edit Social Media Page</small>
        </h1>
    </section>

    <!-- Main content -->
    <section class="contentpc">
        <div class="row">
            <div class="col-sm-12">
                <!-- Horizontal Form -->
                <div class="box box-info">
                    <div class="box-header with-border">
                        <h3 class="box-title">Social Media Page Link</h3>
                    </div>
                    <!-- /.box-header -->
                    <!-- form start -->
                    <form class="form-horizontal" method="post" enctype="multipart/form-data">
                        <div class="box-body">

                            <div class="form-group">
                                <label class="col-sm-4 control-label">Facebook Page</label>

                                <div class="col-sm-8">
                                    <input type="text" name="facebookPage" required="" size="100" value="adsadsad">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label">Twitter Page</label>

                                <div class="col-sm-8">
                                    <input type="text" name="twitterPage" required="" size="100" value="asadsad">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label">Google Plus Page</label>

                                <div class="col-sm-8">
                                    <input type="text" name="googlePlusPage" required="" size="100" value="a">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label">YouTube Page</label>

                                <div class="col-sm-8">
                                    <input type="text" name="youtubePage" required="" size="100" value="a">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label">Linked In Page</label>

                                <div class="col-sm-8">
                                    <input type="text" name="linkedInPage" required="" size="100" value="a">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label">Instagram Page</label>

                                <div class="col-sm-8">
                                    <input type="text" name="instagramPage" required="" size="100" value="a">
                                </div>
                            </div>
                            <div class="form-group">
                                <label class="col-sm-4 control-label">Pinterest Page</label>

                                <div class="col-sm-8">
                                    <input type="text" name="pinterestPage" required="" size="100" value="asadsadsa">
                                </div>
                            </div>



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