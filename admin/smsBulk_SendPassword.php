<?php include('./header.php'); ?>

<div class="content-wrapper" style="min-height: 1524.44px;">
<script language="javascript" type="text/javascript">
    function filter(element) {
        var value = $(element).val();
        var search='';
		value=(value.toUpperCase());
        $("#theList > li").each(function() {
            if ($(this).text().toUpperCase().search(value) > -1) {
                $(this).show();
            }
            else {
                $(this).hide();
            }
        });
    }
</script><br>
<b>Warning</b>:  Undefined array key "id" in <b>/home3/ggsicc/montessorischool.org.in/admin/include/smsBulk_SendPassword.php</b> on line <b>13</b><br>
<br>
<b>Fatal error</b>:  Uncaught mysqli_sql_exception: You have an error in your SQL syntax; check the manual that corresponds to your MySQL server version for the right syntax to use near '' at line 1 in /home3/ggsicc/montessorischool.org.in/admin/include/function/getItemFromID.php:6
Stack trace:
#0 /home3/ggsicc/montessorischool.org.in/admin/include/function/getItemFromID.php(6): mysqli_query(Object(mysqli), 'SELECT * FROM `...')
#1 /home3/ggsicc/montessorischool.org.in/admin/include/smsBulk_SendPassword.php(13): getItemFromID('smstemplates', NULL)
#2 /home3/ggsicc/montessorischool.org.in/admin/index.php(28): include_once('/home3/ggsicc/m...')
#3 {main}
  thrown in <b>/home3/ggsicc/montessorischool.org.in/admin/include/function/getItemFromID.php</b> on line <b>6</b><br>
</div>

<?php include('./footer.php'); ?>