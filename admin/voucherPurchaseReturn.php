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




    <section class="content-header">
        <h1>
            Purchase Return Voucher
            <small> New Purchase Return</small> <a href="index.php?opt=masterItem" class="btn btn-sm btn-danger" target="_blank">Add New Item</a>


        </h1>
    </section>

    <section class="content">
        <div class="row">
            <!-- left column -->
            <div class="col-md-12">
                <!-- general form elements -->


                <div class="box box-primary">
                    <!-- form start -->
                    <form role="form" method="post" action="index.php?opt=voucherPurchaseReturn" enctype="multipart/form-data">
                        <div class="box-body">
                            <div class="form-group">
                                <div class="input-group date">
                                </div>
                                <table class="table table-bordered table-striped" style="width:100%;">
                                    <tbody>
                                        <tr>
                                            <th colspan="2" style="background:red; color:white; ">
                                                <h4 style="font-weight:bold">Purchase Return Voucher No. : 1</h4>
                                            </th>
                                            <input type="hidden" name="voucherNo" value="1" readonly="">

                                            <td style="background:#c951f7;color:white;font-weight:bold;font-size:20px">28 Feb 2025 <input required="" type="hidden" value="2025-02-28" name="date">
                                            </td>


                                        </tr>

                                        <tr>
                                            <th>Purchase Return To </th>
                                            <td>
                                                <select name="mainItem" class="form-control feeGrandItem">
                                                    <option value="13">Bank 1 A/c</option>
                                                    <option value="12">Bank A/c</option>
                                                    <option value="11">Cash </option>
                                                </select>
                                            </td>
                                            <td><input type="text" maxlength="50" name="refNo" placeholder="Referance No." class="form-control"></td>
                                        </tr>
                                        <tr>
                                            <td id="studentDetail" colspan="3" style="background-color: rgb(166, 242, 203);"> ---</td>
                                        </tr>
                                    </tbody>
                                </table>
                                <table class="table table-bordered table-striped" style="width:100%;">
                                    <tbody>
                                        <tr style="background:red; color:white; font-weight: bold">
                                            <th>ITEM</th>
                                            <th style="max-width: 100px">Rate</th>
                                            <th style="max-width: 100px">Qty</th>
                                            <th class="text-right" style="max-width: 100px">AMOUNT</th>
                                        </tr>
                                        <tr id="0">
                                            <th>

                                                <select name="item[]" sr="0" class="form-control itemlist">
                                                    <option value="---">---</option>
                                                </select>

                                            </th>

                                            <th class="rate">
                                                <input type="number" name="rate[]" step=".01" value="0" class="form-control rate text-right" style="" sr="0" min="0">
                                            </th>
                                            <th>
                                                <input type="number" name="qnty[]" step="1" value="0" class="form-control qnty text-right" style="" sr="0" min="0">
                                            </th>


                                            <th>

                                                <input type="number" name="amount[]" step=".01" value="0" class="form-control  text-right amount" style="" sr="0">
                                            </th>
                                        </tr>

                                        <tr id="1" style="display: none;">
                                            <th>

                                                <select name="item[]" sr="1" class="form-control itemlist">
                                                    <option value="---">---</option>
                                                </select>

                                            </th>

                                            <th class="rate">
                                                <input type="number" name="rate[]" step=".01" value="0" class="form-control rate text-right" style="" sr="1" min="0">
                                            </th>
                                            <th>
                                                <input type="number" name="qnty[]" step="1" value="0" class="form-control qnty text-right" style="" sr="1" min="0">
                                            </th>


                                            <th>

                                                <input type="number" name="amount[]" step=".01" value="0" class="form-control  text-right amount" style="" sr="1">
                                            </th>
                                        </tr>

                                        <tr id="2" style="display: none;">
                                            <th>

                                                <select name="item[]" sr="2" class="form-control itemlist">
                                                    <option value="---">---</option>
                                                </select>

                                            </th>

                                            <th class="rate">
                                                <input type="number" name="rate[]" step=".01" value="0" class="form-control rate text-right" style="" sr="2" min="0">
                                            </th>
                                            <th>
                                                <input type="number" name="qnty[]" step="1" value="0" class="form-control qnty text-right" style="" sr="2" min="0">
                                            </th>


                                            <th>

                                                <input type="number" name="amount[]" step=".01" value="0" class="form-control  text-right amount" style="" sr="2">
                                            </th>
                                        </tr>

                                        <tr id="3" style="display: none;">
                                            <th>

                                                <select name="item[]" sr="3" class="form-control itemlist">
                                                    <option value="---">---</option>
                                                </select>

                                            </th>

                                            <th class="rate">
                                                <input type="number" name="rate[]" step=".01" value="0" class="form-control rate text-right" style="" sr="3" min="0">
                                            </th>
                                            <th>
                                                <input type="number" name="qnty[]" step="1" value="0" class="form-control qnty text-right" style="" sr="3" min="0">
                                            </th>


                                            <th>

                                                <input type="number" name="amount[]" step=".01" value="0" class="form-control  text-right amount" style="" sr="3">
                                            </th>
                                        </tr>

                                        <tr id="4" style="display: none;">
                                            <th>

                                                <select name="item[]" sr="4" class="form-control itemlist">
                                                    <option value="---">---</option>
                                                </select>

                                            </th>

                                            <th class="rate">
                                                <input type="number" name="rate[]" step=".01" value="0" class="form-control rate text-right" style="" sr="4" min="0">
                                            </th>
                                            <th>
                                                <input type="number" name="qnty[]" step="1" value="0" class="form-control qnty text-right" style="" sr="4" min="0">
                                            </th>


                                            <th>

                                                <input type="number" name="amount[]" step=".01" value="0" class="form-control  text-right amount" style="" sr="4">
                                            </th>
                                        </tr>

                                        <tr id="5" style="display: none;">
                                            <th>

                                                <select name="item[]" sr="5" class="form-control itemlist">
                                                    <option value="---">---</option>
                                                </select>

                                            </th>

                                            <th class="rate">
                                                <input type="number" name="rate[]" step=".01" value="0" class="form-control rate text-right" style="" sr="5" min="0">
                                            </th>
                                            <th>
                                                <input type="number" name="qnty[]" step="1" value="0" class="form-control qnty text-right" style="" sr="5" min="0">
                                            </th>


                                            <th>

                                                <input type="number" name="amount[]" step=".01" value="0" class="form-control  text-right amount" style="" sr="5">
                                            </th>
                                        </tr>

                                        <tr id="6" style="display: none;">
                                            <th>

                                                <select name="item[]" sr="6" class="form-control itemlist">
                                                    <option value="---">---</option>
                                                </select>

                                            </th>

                                            <th class="rate">
                                                <input type="number" name="rate[]" step=".01" value="0" class="form-control rate text-right" style="" sr="6" min="0">
                                            </th>
                                            <th>
                                                <input type="number" name="qnty[]" step="1" value="0" class="form-control qnty text-right" style="" sr="6" min="0">
                                            </th>


                                            <th>

                                                <input type="number" name="amount[]" step=".01" value="0" class="form-control  text-right amount" style="" sr="6">
                                            </th>
                                        </tr>

                                        <tr id="7" style="display: none;">
                                            <th>

                                                <select name="item[]" sr="7" class="form-control itemlist">
                                                    <option value="---">---</option>
                                                </select>

                                            </th>

                                            <th class="rate">
                                                <input type="number" name="rate[]" step=".01" value="0" class="form-control rate text-right" style="" sr="7" min="0">
                                            </th>
                                            <th>
                                                <input type="number" name="qnty[]" step="1" value="0" class="form-control qnty text-right" style="" sr="7" min="0">
                                            </th>


                                            <th>

                                                <input type="number" name="amount[]" step=".01" value="0" class="form-control  text-right amount" style="" sr="7">
                                            </th>
                                        </tr>

                                        <tr id="8" style="display: none;">
                                            <th>

                                                <select name="item[]" sr="8" class="form-control itemlist">
                                                    <option value="---">---</option>
                                                </select>

                                            </th>

                                            <th class="rate">
                                                <input type="number" name="rate[]" step=".01" value="0" class="form-control rate text-right" style="" sr="8" min="0">
                                            </th>
                                            <th>
                                                <input type="number" name="qnty[]" step="1" value="0" class="form-control qnty text-right" style="" sr="8" min="0">
                                            </th>


                                            <th>

                                                <input type="number" name="amount[]" step=".01" value="0" class="form-control  text-right amount" style="" sr="8">
                                            </th>
                                        </tr>

                                        <tr id="9" style="display: none;">
                                            <th>

                                                <select name="item[]" sr="9" class="form-control itemlist">
                                                    <option value="---">---</option>
                                                </select>

                                            </th>

                                            <th class="rate">
                                                <input type="number" name="rate[]" step=".01" value="0" class="form-control rate text-right" style="" sr="9" min="0">
                                            </th>
                                            <th>
                                                <input type="number" name="qnty[]" step="1" value="0" class="form-control qnty text-right" style="" sr="9" min="0">
                                            </th>


                                            <th>

                                                <input type="number" name="amount[]" step=".01" value="0" class="form-control  text-right amount" style="" sr="9">
                                            </th>
                                        </tr>

                                        <tr id="10" style="display: none;">
                                            <th>

                                                <select name="item[]" sr="10" class="form-control itemlist">
                                                    <option value="---">---</option>
                                                </select>

                                            </th>

                                            <th class="rate">
                                                <input type="number" name="rate[]" step=".01" value="0" class="form-control rate text-right" style="" sr="10" min="0">
                                            </th>
                                            <th>
                                                <input type="number" name="qnty[]" step="1" value="0" class="form-control qnty text-right" style="" sr="10" min="0">
                                            </th>


                                            <th>

                                                <input type="number" name="amount[]" step=".01" value="0" class="form-control  text-right amount" style="" sr="10">
                                            </th>
                                        </tr>

                                        <tr id="11" style="display: none;">
                                            <th>

                                                <select name="item[]" sr="11" class="form-control itemlist">
                                                    <option value="---">---</option>
                                                </select>

                                            </th>

                                            <th class="rate">
                                                <input type="number" name="rate[]" step=".01" value="0" class="form-control rate text-right" style="" sr="11" min="0">
                                            </th>
                                            <th>
                                                <input type="number" name="qnty[]" step="1" value="0" class="form-control qnty text-right" style="" sr="11" min="0">
                                            </th>


                                            <th>

                                                <input type="number" name="amount[]" step=".01" value="0" class="form-control  text-right amount" style="" sr="11">
                                            </th>
                                        </tr>

                                        <tr id="12" style="display: none;">
                                            <th>

                                                <select name="item[]" sr="12" class="form-control itemlist">
                                                    <option value="---">---</option>
                                                </select>

                                            </th>

                                            <th class="rate">
                                                <input type="number" name="rate[]" step=".01" value="0" class="form-control rate text-right" style="" sr="12" min="0">
                                            </th>
                                            <th>
                                                <input type="number" name="qnty[]" step="1" value="0" class="form-control qnty text-right" style="" sr="12" min="0">
                                            </th>


                                            <th>

                                                <input type="number" name="amount[]" step=".01" value="0" class="form-control  text-right amount" style="" sr="12">
                                            </th>
                                        </tr>

                                        <tr id="13" style="display: none;">
                                            <th>

                                                <select name="item[]" sr="13" class="form-control itemlist">
                                                    <option value="---">---</option>
                                                </select>

                                            </th>

                                            <th class="rate">
                                                <input type="number" name="rate[]" step=".01" value="0" class="form-control rate text-right" style="" sr="13" min="0">
                                            </th>
                                            <th>
                                                <input type="number" name="qnty[]" step="1" value="0" class="form-control qnty text-right" style="" sr="13" min="0">
                                            </th>


                                            <th>

                                                <input type="number" name="amount[]" step=".01" value="0" class="form-control  text-right amount" style="" sr="13">
                                            </th>
                                        </tr>

                                        <tr id="14" style="display: none;">
                                            <th>

                                                <select name="item[]" sr="14" class="form-control itemlist">
                                                    <option value="---">---</option>
                                                </select>

                                            </th>

                                            <th class="rate">
                                                <input type="number" name="rate[]" step=".01" value="0" class="form-control rate text-right" style="" sr="14" min="0">
                                            </th>
                                            <th>
                                                <input type="number" name="qnty[]" step="1" value="0" class="form-control qnty text-right" style="" sr="14" min="0">
                                            </th>


                                            <th>

                                                <input type="number" name="amount[]" step=".01" value="0" class="form-control  text-right amount" style="" sr="14">
                                            </th>
                                        </tr>

                                        <tr id="15" style="display: none;">
                                            <th>

                                                <select name="item[]" sr="15" class="form-control itemlist">
                                                    <option value="---">---</option>
                                                </select>

                                            </th>

                                            <th class="rate">
                                                <input type="number" name="rate[]" step=".01" value="0" class="form-control rate text-right" style="" sr="15" min="0">
                                            </th>
                                            <th>
                                                <input type="number" name="qnty[]" step="1" value="0" class="form-control qnty text-right" style="" sr="15" min="0">
                                            </th>


                                            <th>

                                                <input type="number" name="amount[]" step=".01" value="0" class="form-control  text-right amount" style="" sr="15">
                                            </th>
                                        </tr>

                                        <tr id="16" style="display: none;">
                                            <th>

                                                <select name="item[]" sr="16" class="form-control itemlist">
                                                    <option value="---">---</option>
                                                </select>

                                            </th>

                                            <th class="rate">
                                                <input type="number" name="rate[]" step=".01" value="0" class="form-control rate text-right" style="" sr="16" min="0">
                                            </th>
                                            <th>
                                                <input type="number" name="qnty[]" step="1" value="0" class="form-control qnty text-right" style="" sr="16" min="0">
                                            </th>


                                            <th>

                                                <input type="number" name="amount[]" step=".01" value="0" class="form-control  text-right amount" style="" sr="16">
                                            </th>
                                        </tr>

                                        <tr id="17" style="display: none;">
                                            <th>

                                                <select name="item[]" sr="17" class="form-control itemlist">
                                                    <option value="---">---</option>
                                                </select>

                                            </th>

                                            <th class="rate">
                                                <input type="number" name="rate[]" step=".01" value="0" class="form-control rate text-right" style="" sr="17" min="0">
                                            </th>
                                            <th>
                                                <input type="number" name="qnty[]" step="1" value="0" class="form-control qnty text-right" style="" sr="17" min="0">
                                            </th>


                                            <th>

                                                <input type="number" name="amount[]" step=".01" value="0" class="form-control  text-right amount" style="" sr="17">
                                            </th>
                                        </tr>

                                        <tr id="18" style="display: none;">
                                            <th>

                                                <select name="item[]" sr="18" class="form-control itemlist">
                                                    <option value="---">---</option>
                                                </select>

                                            </th>

                                            <th class="rate">
                                                <input type="number" name="rate[]" step=".01" value="0" class="form-control rate text-right" style="" sr="18" min="0">
                                            </th>
                                            <th>
                                                <input type="number" name="qnty[]" step="1" value="0" class="form-control qnty text-right" style="" sr="18" min="0">
                                            </th>


                                            <th>

                                                <input type="number" name="amount[]" step=".01" value="0" class="form-control  text-right amount" style="" sr="18">
                                            </th>
                                        </tr>

                                        <tr id="19" style="display: none;">
                                            <th>

                                                <select name="item[]" sr="19" class="form-control itemlist">
                                                    <option value="---">---</option>
                                                </select>

                                            </th>

                                            <th class="rate">
                                                <input type="number" name="rate[]" step=".01" value="0" class="form-control rate text-right" style="" sr="19" min="0">
                                            </th>
                                            <th>
                                                <input type="number" name="qnty[]" step="1" value="0" class="form-control qnty text-right" style="" sr="19" min="0">
                                            </th>


                                            <th>

                                                <input type="number" name="amount[]" step=".01" value="0" class="form-control  text-right amount" style="" sr="19">
                                            </th>
                                        </tr>



                                        <tr style="background:#155766">
                                            <td colspan="2">
                                                <input type="text" name="nerration" class="form-control" maxlength="250" placeholder="Details about this entry">
                                            </td>
                                            <th id="qntytotal" style="color: white;    font-weight: bold;    font-size: 40px;    text-align: right;"></th>

                                            <th id="grandtotal" style="color: white;    font-weight: bold;    font-size: 40px;    text-align: right;"></th>
                                            <input type="hidden" name="_grandtotal" id="_grandtotal" value="0">
                                        </tr>
                                        <tr>

                                            <td colspan="4" class="text-right">
                                                <button type="submit" name="submit" value="Save Purchase Return Voucher" class="btn btn-danger form-control" id="VoucherSubmit" style="display: none;">Save Purchase Return Voucher</button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </section>
    <script src="include/stockvouchers.js"></script>
    <script src="include/stockvouchersBalance.js">
        
    </script>
</div>

<?php include('./footer.php'); ?>