<?php include './header.php'; ?>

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
</script>  <section class="content">
      <div class="row">
        <div class="col-xs-12">
          <div class="box">
            <div class="box-header">
              Edit System WA Template / Restore Default Template 
            </div>
            <!-- /.box-header -->
             <div class="box-body">
             	              
					&#xFEFF;
					&#xFEFF;

					&#xFEFF;
					&#xFEFF;

					&#xFEFF;
<table id="example1" class="table table-bordered table-striped">
                <thead>
                <tr><th>Name</th><th>Message</th></tr>                </thead>
                <tbody>
            	<tr><td><b>NewStudentAdmission</b><br><a href="index.php?opt=WASystemTemp&amp;editID=0" class="btn btn-warning btn-sm">Edit</a><br><br>
						<a href="index.php?opt=WASystemTemp&amp;restoreID=0" class="btn btn-danger btn-sm">Restore Default</a><br>
						</td><td><pre>*MONTESSORI GLOBAL SCHOOL*
----------------------------------------------------------
Dear #name#, 

Your admission has been done in MONTESSORI GLOBAL SCHOOL. Your ID number is #id#


#name# का एड्मिशन MONTESSORI GLOBAL SCHOOL में सफलतापूर्वक हो गया है और इनका ID नंबर  #id# है। 

*Admission Details :*

*Class   :* #class#
*Section :* #section#
*Roll No :* #rollno#
---------------------------------------------------------- 
MONTESSORI GLOBAL SCHOOL, Brahmanwas Teh. Julana, Jind - Rohtak Road, Distt. Jind
Mob. : Call: 8683843437, 8683043437
Web. : https://montessorischool.org.in
</pre></td></tr><tr></tr><tr><td><b>FeeReceipt</b><br><a href="index.php?opt=WASystemTemp&amp;editID=1" class="btn btn-warning btn-sm">Edit</a><br><br>
						<a href="index.php?opt=WASystemTemp&amp;restoreID=1" class="btn btn-danger btn-sm">Restore Default</a><br>
						</td><td><pre>*MONTESSORI GLOBAL SCHOOL*
Fee Receipt No. :  
----------------------------------------------------------
Dear #name#, 

Your fee ₹ #receiveamount#/- has been deposited till #lastmonth#. Current Pending fee is ₹ #feebalance#/-.

आपकी #lastmonth# तक  की फी ₹ #receiveamount#/- जमा की गई है। अपका  फी बैलेंस ₹ #feebalance#/- रह गया है।   
 
---------------------------------------------------------- 
MONTESSORI GLOBAL SCHOOL, Brahmanwas Teh. Julana, Jind - Rohtak Road, Distt. Jind
Mob. : Call: 8683843437, 8683043437
Web. : https://montessorischool.org.in
</pre></td></tr><tr></tr><tr><td><b>FeePendingReport</b><br><a href="index.php?opt=WASystemTemp&amp;editID=2" class="btn btn-warning btn-sm">Edit</a><br><br>
						<a href="index.php?opt=WASystemTemp&amp;restoreID=2" class="btn btn-danger btn-sm">Restore Default</a><br>
						</td><td><pre>MONTESSORI GLOBAL SCHOOL
----------------------------------------------------------
Dear Parent,

₹ #dueamount#/- fee is due of #name# upto #duemonth# month. Kindly pay the pending Rs.#dueamount#/- fee in 3 days.


#name# की #duemonth# माह तक की ₹ #dueamount#/- फी बाकी है।  कृपया इसको 3 दिनों के अंदर जमा करवा दें। 
 
---------------------------------------------------------- 
MONTESSORI GLOBAL SCHOOL, Brahmanwas Teh. Julana, Jind - Rohtak Road, Distt. Jind
Mob. : Call: 8683843437, 8683043437
Web. : https://montessorischool.org.in
</pre></td></tr><tr></tr><tr><td><b>Student_Absent</b><br><a href="index.php?opt=WASystemTemp&amp;editID=3" class="btn btn-warning btn-sm">Edit</a><br><br>
						<a href="index.php?opt=WASystemTemp&amp;restoreID=3" class="btn btn-danger btn-sm">Restore Default</a><br>
						</td><td><pre>*#name# is absent in school* 
----------------------------------------------------------
Date : #date#

Today #name# is absent in school. 

आज #name# स्कूल नहीं आयें हैं।  
---------------------------------------------------------- 
MONTESSORI GLOBAL SCHOOL
Mob. : Call: 8683843437, 8683043437
Web. : https://montessorischool.org.in
</pre></td></tr><tr></tr><tr><td><b>Student_Present</b><br><a href="index.php?opt=WASystemTemp&amp;editID=4" class="btn btn-warning btn-sm">Edit</a><br><br>
						<a href="index.php?opt=WASystemTemp&amp;restoreID=4" class="btn btn-danger btn-sm">Restore Default</a><br>
						</td><td><pre>*Date : #date#* #name# is Present 
----------------------------------------------------------
Date : #date#

Today #name# is present in school. 

आज #name# स्कूल में उपस्थित  हैं।  
---------------------------------------------------------- 
MONTESSORI GLOBAL SCHOOL
Mob. : Call: 8683843437, 8683043437
Web. : https://montessorischool.org.in
</pre></td></tr><tr></tr><tr><td><b>Birthday</b><br><a href="index.php?opt=WASystemTemp&amp;editID=5" class="btn btn-warning btn-sm">Edit</a><br><br>
						<a href="index.php?opt=WASystemTemp&amp;restoreID=5" class="btn btn-danger btn-sm">Restore Default</a><br>
						</td>
					<td><pre>*Happy Birthday #name#* 
----------------------------------------------------------
Date : #date#

Dear #name#, 
Study hard, work hard and don’t forget to live hard. As long as you work hard and never stop believing in yourself, good luck and success shall always accompany you. 

MONTESSORI GLOBAL SCHOOL, Brahmanwas Teh. Julana, Jind - Rohtak Road, Distt. Jind wish you Happy Birthday!

---------------------------------------------------------- 
MONTESSORI GLOBAL SCHOOL, Brahmanwas Teh. Julana, Jind - Rohtak Road, Distt. Jind
Mob. : Call: 8683843437, 8683043437
Web. : https://montessorischool.org.in
</pre></td></tr><tr>                </tr></tbody>
                <tfoot>
                <tr><th>Name</th><th>Message</th></tr>                
                </tfoot>
              </table>

            </div>
          </div>
       </div>
    </div>
</section>  
<script>
	function removeLine(id){
	    $.post("include/WA_RemoveLine.php", { id: id},
            function(data){
                // callack function gets executed
                $("#message").text(data);
                $("#"+id).remove();
        });
	}
	function sendWA(){
		var rowCount = 0; 
		var id=0;
		const myTimeout = setInterval(myGreeting, 5000);

		function myGreeting() {
		  rowCount = $('#example1 >tbody >tr').length;
		  if(rowCount<2){
		  	myStopFunction();
		  }
		  id=$('.line').first().find('td').eq(0).text();
		  $.post("include/WA_SendBulkID.php", { id: id},
            function(data){
                // callack function gets executed
                $("#message").text(data);
                $("#"+id).remove();
          });
          
		}
		
		function myStopFunction() {
		  clearTimeout(myTimeout);
		}
		
		
	
	}
	function sendSingleWA(id) {
		  $.post("include/WA_SendBulkID.php", { id: id},
            function(data){
                // callack function gets executed
                $("#message").text(data);
                $("#"+id).remove();
          });
		}
</script>
</div>

<?php include './footer.php'; ?>