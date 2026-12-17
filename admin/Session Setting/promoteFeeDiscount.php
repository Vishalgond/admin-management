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
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title"><br>Student Monthly Fee Discount Amount Transfer
                            <form>
                                <input type="hidden" name="opt" value="promoteFeeDiscount">
                                Transfer From Session : <select name="fromSession" class="">
                                    <option value="1">2022-23</option>
                                    <option value="2">2023-24</option>
                                    <option value="3" selected="">2024-25</option>
                                    <option value="4">2025-26</option>
                                </select> ==&gt; To Session : <select name="toSession" class="">
                                    <option value="1">2022-23</option>
                                    <option value="2">2023-24</option>
                                    <option value="3" selected="">2024-25</option>
                                    <option value="4">2025-26</option>
                                </select>
                                <h3>Error.. You can't transfer fee discount amount in same or previous session</h3>
                                <h3><input type="submit" value="CORRECT"></h3>
                            </form>
                        </h3>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>


<?php include('./footer.php'); ?>