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
    </script> <!-- Main content for Table -->
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <!-- /.box-header -->
                    <div class="box-body">

                        <h3 style="background:yellow; color:red">Birthday WhatsApp SMS to Student - Session 2024-25</h3>
                        <form method="post">
                            Type BirthDay Message Here : <br>
                            <textarea rows="8" cols="120" maxlength="640" name="message">*Happy Birthday #name#* 
----------------------------------------------------------
Date : #date#

Dear #name#, 
Study hard, work hard and don’t forget to live hard. As long as you work hard and never stop believing in yourself, good luck and success shall always accompany you. 

MONTESSORI GLOBAL SCHOOL, Brahmanwas Teh. Julana, Jind - Rohtak Road, Distt. Jind wish you Happy Birthday!

---------------------------------------------------------- 
MONTESSORI GLOBAL SCHOOL, Brahmanwas Teh. Julana, Jind - Rohtak Road, Distt. Jind
Mob. : Call: 8683843437, 8683043437
Web. : https://montessorischool.org.in
</textarea><br>
                            <input type="submit" value="Send Birthday SMS" class="btn btn-success">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>Mobile</th>
                                        <th>Class</th>
                                        <th>Section</th>
                                        <th>Name</th>
                                        <th>FatherName</th>
                                        <th>Gender</th>
                                        <th>Birth Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>Mobile</th>
                                        <th>Class</th>
                                        <th>Section</th>
                                        <th>Name</th>
                                        <th>FatherName</th>
                                        <th>Gender</th>
                                        <th>Birth Date</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>



    <!-- DataTables -->
</div>

<?php include './footer.php'; ?>