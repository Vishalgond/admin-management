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
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title" id="message">Whatsapp Bulk SMS Que</h3> <button class="btn btn-success bts-xs" onclick="sendWA()">Send All WhatsApp</button>
                        <form method="post" style="display:inline"> <input type="submit" value="Delete All Pending WA Messages" class="btn btn-danger" name="clearAllPengingWAMessages"> </form>
                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Number</th>
                                    <th>Message</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>ID</th>
                                    <th>Number</th>
                                    <th>Message</th>
                                </tr>
                            </tfoot>
                        </table>

                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        function removeLine(id) {
            $.post("include/WA_RemoveLine.php", {
                    id: id
                },
                function(data) {
                    // callack function gets executed
                    $("#message").text(data);
                    $("#" + id).remove();
                });
        }

        function sendWA() {
            var rowCount = 0;
            var id = 0;
            const myTimeout = setInterval(myGreeting, 5000);

            function myGreeting() {
                rowCount = $('#example1 >tbody >tr').length;
                if (rowCount < 2) {
                    myStopFunction();
                }
                id = $('.line').first().find('td').eq(0).text();
                $.post("include/WA_SendBulkID.php", {
                        id: id
                    },
                    function(data) {
                        // callack function gets executed
                        $("#message").text(data);
                        $("#" + id).remove();
                    });

            }

            function myStopFunction() {
                clearTimeout(myTimeout);
            }



        }

        function sendSingleWA(id) {
            $.post("include/WA_SendMessageFromTaskList.php", {
                    id: id
                },
                function(data) {
                    // callack function gets executed
                    $("#message").text(data);
                    $("#" + id).remove();
                });
        }
    </script>
</div>

<?php include './footer.php'; ?>