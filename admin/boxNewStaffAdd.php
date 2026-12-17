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
</script><section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
         
         
          <div class="box box-primary">
            <div class="box-header with-border">
              <h3 class="box-title">
              	 <img class="img-circle" style="width:40px;" src="uploadedStaffPhoto/resized_"> Edit Record of               	</h3>
            </div>
            <!-- /.box-header -->
            <!-- form start -->
            <form role="form" method="post" action="index.php?opt=listStaff" enctype="multipart/form-data">
              <div class="box-body">
                <div class="form-group">
                	<table class="table table-bordered table-striped" style="width:100%;">
						<tbody><tr><th class="width=15%;">Name</th><td><input type="text" maxlength="50" class="form-control" required="" name="name" placeholder="Staff Name" value=""></td>
							<th>Post </th><td>
								
							<select name="post" class="form-control"><option value="3">Clerk</option><option value="10">COORDINATOR </option><option value="11">EXAM CONTROLLER</option><option value="5">Management</option><option value="4">Peon</option><option value="1" selected="">Principal</option><option value="2">Teacher</option><option value="9">VICE PRINCIPAL</option></select>							</td>
							
							<th>Date of Birth</th>
							<td>
								<div class="input-group date">
				                  <div class="input-group-addon">
				                    <i class="fa fa-calendar"></i>
				                  </div>
				                  <input class="form-control datepicker-example" type="date" name="DOB" value="">
				                </div>
								<!-- /.input group -->
				              
							</td>
							<!--
							<th>Section</th><td>
							<br />
<b>Warning</b>:  Undefined array key "sectionID" in <b>/home3/ggsicc/montessorischool.org.in/admin/include/boxNewStaffAdd.php</b> on line <b>60</b><br />
<select name='sectionID' class='form-control' ><option value=1>A</option><option value=2>B</option><option value=3>C</option></select>							</td>
							-->
						</tr>
						<tr>
							<th>C.Address1</th><td><input class="form-control" type="text" maxlength="50" name="address1" placeholder="Communication Address Line 1" value=""></td>
							<th>C.Address2</th><td><input class="form-control" type="text" maxlength="50" name="address2" placeholder="Communication Address Line 2" value=""></td>
							<th>C.City</th><td><input class="form-control" type="text" maxlength="50" name="city" placeholder="Communication Address City Name" value=""></td>
						</tr>
						<tr>
							<th>P.Address1</th><td><input class="form-control" type="text" maxlength="50" name="p_address1" placeholder="Permanent Address Line 1" value=""></td>
							<th>P.Address2</th><td><input class="form-control" type="text" maxlength="50" name="p_address2" placeholder="Permanent Address Line 2" value=""></td>
							<th>P.City</th><td><input class="form-control" type="text" maxlength="50" name="p_city" placeholder="Permanent Address City Name" value=""></td>
						</tr>
						<tr>
							
							<th>Mobile1</th><td><input class="form-control" required="" type="number" min="1000000000" max="9999999999" step="1" name="mobile1" placeholder="Mobile Number 1" value=""></td>
							<th>Mobile2</th><td><input class="form-control" type="number" min="1000000000" max="9999999999" step="1" name="mobile2" placeholder="Mobile Number 2" value=""></td>
							<th>Gender</th>
							<td>
																		<input type="radio" name="gender" value="M" checked="">Male
										<input type="radio" name="gender" value="F">Female
																	 
							</td>
							
							
						</tr>
						<tr>
							<th>Qualification</th><td><input class="form-control" type="text" maxlength="50" name="qualification" placeholder="Educaion Qualification" value=""></td>
							<th>
								Photo
							 <img class="img-circle" style="width:40px;" src="uploadedStaffPhoto/resized_">							</th><td><input type="file" name="photo" multiple="" accept="image/*" placeholder="Select Passport Photo"></td>
							<th>Joining Date</th>
							<td>
								<div class="input-group date">
				                  <div class="input-group-addon">
				                    <i class="fa fa-calendar"></i>
				                  </div>
				                  <input required="" class="form-control datepicker-example" type="date" value="2025-02-28" name="joiningDate">
				                </div>
								<!-- /.input group -->
							</td>
							
						</tr>
						<tr>
							<th>Expert in</th><td><input class="form-control" type="text" maxlength="100" name="experties" value="" placeholder="Subject, Area, Work"></td>
							<th>Rank for Website</th><td><input class="form-control" type="number" name="rank" step="1" value="" placeholder="Give 0 for No display"></td>
							<th>Adhar No.</th><td><input class="form-control" type="text" maxlength="15" name="adhar" value="" placeholder="Adhar Number"></td>
						</tr>
						<tr>
							<th>Father</th><td><input required="" class="form-control" type="text" maxlength="50" name="father" value="" placeholder="Father's Name"></td>
							<th>Mother</th><td><input required="" class="form-control" type="text" maxlength="50" name="mother" value="" placeholder="Mother's Name"></td>
							<th>Month Salery</th><td><input required="" class="form-control" type="number" max="1000000" min="0" name="salery" value="" placeholder="Monthly Salery"></td>
						</tr>
						<tr>
							<th>Married</th>
							<td>
																		<input type="radio" name="married" value="Y" checked="">Yes
										<input type="radio" name="married" value="N">No
																	 
							</td>
							
							<th>Spouce Name</th><td><input class="form-control" type="text" maxlength="50" name="spouce" value="" placeholder="Spouce Name (If Married)"></td>
							
							
																<td class="text-center" colspan="2">
									<input type="hidden" name="act" value="newStaff">
								<button type="submit" class="btn btn-primary">Save Staff</button>	
																
							</td>
							
						</tr>
					
					</tbody></table>
                	
	                  
                </div>
              </div>
             
            </form>
            <a href="index.php?opt=listStaff"><button class="btn btn-primary">CANCLE</button></a>
         </div>
         
 	    </div>
     </div>
    </section> 
    
</div>


<?php include('./footer.php'); ?>