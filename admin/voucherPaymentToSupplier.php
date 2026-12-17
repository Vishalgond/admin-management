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
</script><section class="content-header">
      <h1>
        Payment to Supplier
        <small> Payment of Inventory Item Purchase</small>        
      </h1>
</section>
<section class="content">
      <div class="row">
        <!-- left column -->
        <div class="col-md-12">
          <!-- general form elements -->
         
         
          <div class="box box-primary">
            <!-- form start -->
                        <form role="form" method="post" enctype="multipart/form-data">
              <div class="box-body">
                <div class="form-group">
                	<table class="table table-bordered table-striped" style="width:100%;">
                		<tbody><tr style="background: red;    color: white;">
                			<th colspan="2"><h3>Payment Voucher No. : 1</h3>
                					<input type="hidden" name="voucherNo" value="1" readonly="">
                			
                			</th>
                			
							<td style="background:#c951f7;color:white;font-weight:bold;font-size:20px">28 Feb 2025                					<input required="" type="hidden" value="2025-02-28" name="date">
                					
                				                			</td>
                			
                		</tr>
                		
						<tr>
							<th>Paid To : </th>
							<td>
							<select name="mainItem" class="form-control feeGrandItem"></select>	
							</td>
							<td><input type="text" maxlength="50" name="studentID" placeholder="Referance No." class="form-control"></td>
						</tr>
						
						<tr style="background:bisque"><th colspan="2">ITEMS</th><th class="text-right">AMOUNT</th></tr>
						
						<tr>
							<th colspan="2">
								<select name="item1" class="form-control"><option>  </option><option value="-2">Additional Fee</option><option value="13">Bank 1 A/c</option><option value="12">Bank A/c</option><option value="11">Cash </option><option value="-3">Concession in Fee</option><option value="18">Donation</option><option value="16">Office Exp.</option><option value="-4">Salery</option><option value="17">Stationery</option></select>							</th>
							<th>
								<input type="number" name="amount1" step="1" value="0" class="form-control amount text-right">
							</th>
						</tr>
						<tr>
							<th colspan="2">
								<select name="item2" class="form-control"><option>  </option><option value="-2">Additional Fee</option><option value="13">Bank 1 A/c</option><option value="12">Bank A/c</option><option value="11">Cash </option><option value="-3">Concession in Fee</option><option value="18">Donation</option><option value="16">Office Exp.</option><option value="-4">Salery</option><option value="17">Stationery</option></select>							</th>
							<th>
								<input type="number" name="amount2" step="1" value="0" class="form-control amount text-right">
							</th>
						</tr>
						<tr>
							<th colspan="2">
								<select name="item3" class="form-control"><option>  </option><option value="-2">Additional Fee</option><option value="13">Bank 1 A/c</option><option value="12">Bank A/c</option><option value="11">Cash </option><option value="-3">Concession in Fee</option><option value="18">Donation</option><option value="16">Office Exp.</option><option value="-4">Salery</option><option value="17">Stationery</option></select>							</th>
							<th>
								<input type="number" name="amount3" step="1" value="0" class="form-control amount text-right">
							</th>
						</tr>
						<tr>
							<th colspan="2">
								<select name="item4" class="form-control"><option>  </option><option value="-2">Additional Fee</option><option value="13">Bank 1 A/c</option><option value="12">Bank A/c</option><option value="11">Cash </option><option value="-3">Concession in Fee</option><option value="18">Donation</option><option value="16">Office Exp.</option><option value="-4">Salery</option><option value="17">Stationery</option></select>							</th>
							<th>
								<input type="number" name="amount4" step="1" value="0" class="form-control amount text-right">
							</th>
						</tr>
						<tr>
							<th colspan="2">
								<select name="item5" class="form-control"><option>  </option><option value="-2">Additional Fee</option><option value="13">Bank 1 A/c</option><option value="12">Bank A/c</option><option value="11">Cash </option><option value="-3">Concession in Fee</option><option value="18">Donation</option><option value="16">Office Exp.</option><option value="-4">Salery</option><option value="17">Stationery</option></select>							</th>
							<th>
								<input type="number" name="amount5" step="1" value="0" class="form-control amount text-right">
							</th>
						</tr>
						
						<tr style="background:#8fb5e4"><td colspan="2">
							<textarea name="nerration" rows="3" cols="40" maxlength="500" placeholder="Details about this entry" class="form-control"></textarea>
						</td>
						<th><input type="number" name="total" readonly="" step="1" value="0" class="form-control amount text-right"></th></tr>
						<tr>
							<td></td><td></td>
							<td><input type="hidden" name="submit" value="submit">
								<button type="reset" value="Reset" class="btn btn-warning">Reset</button>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
								<button type="submit" value="submit" class="btn btn-success" style="display: inline;">SAVE</button></td>
						</tr>
					</tbody></table>
					
                </div>
              </div>
            </form>
         </div>
         
 	    </div>
     </div>
    </section> 
    
<script src="js/vouchers.js"></script>
</div>

<?php include('./footer.php'); ?>