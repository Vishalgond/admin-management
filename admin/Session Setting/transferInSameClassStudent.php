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
                        <h3 class="box-title"><br>Student Transfer in Same Session
                            <form method="post">
                                <input type="hidden" name="opt" value="promoteStudent">
                                Transfer From Session : <select name="fromSession" class="">
                                    <option value="1">2022-23</option>
                                    <option value="2">2023-24</option>
                                    <option value="3">2024-25</option>
                                    <option value="4">2025-26</option>
                                </select> ==&gt; To Session : <select name="toSession" class="">
                                    <option value="1">2022-23</option>
                                    <option value="2">2023-24</option>
                                    <option value="3">2024-25</option>
                                    <option value="4">2025-26</option>
                                </select> <br>
                                Transfer From Class <select name="fromClass" class="">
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
                                </select> &amp; Section <select name="fromSection" class="">
                                    <option value="1" selected="">A</option>
                                    <option value="2">B</option>
                                    <option value="3">C</option>
                                </select> ==&gt; To Class <select name="toClass" class="">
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
                                </select> &amp; Section <select name="toSection" class="">
                                    <option value="1" selected="">A</option>
                                    <option value="2">B</option>
                                    <option value="3">C</option>
                                </select>
                                <h3>Error.. You can't transfer student in same class</h3>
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