
<?php include('header.php'); ?>
    <!-- Right side column. Contains the navbar and content of the page -->
    <div class="content-wrapper" style="min-height: 1530px;">
      <script language="javascript" type="text/javascript">
        function filter(element) {
          var value = $(element).val();
          var search = '';
          value = (value.toUpperCase());
          $("#theList > li").each(function () {
            if ($(this).text().toUpperCase().search(value) > -1) {
              $(this).show();
            }
            else {
              $(this).hide();
            }
          });
        }
      </script> <!-- Morris charts -->
      <link rel="stylesheet" href="https://maucomputers.com/SMS/admin/bower_components/morris.js/morris.css">
      <!-- Morris.js charts -->
      <script src="https://maucomputers.com/SMS/admin/bower_components/raphael/raphael.min.js"></script>
      <script src="https://maucomputers.com/SMS/admin/bower_components/morris.js/morris.min.js"></script>
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <h1>
          Bharati International School <small>Digital School ERP Software | Ver. : 17 <a
              href="index.php?opt=updateSoftware" class="btn btn-xs btn-danger">Check for Update</a></small>
        </h1>
        <ol class="breadcrumb">
          <li><a href="index.php"><i class="fa fa-dashboard"></i> Home</a></li>
          <li class="active">Dashboard</li>
        </ol>
      </section>

      <!-- Main content -->
      <section class="content">
        <div class="row">
          <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box">
              <span class="info-box-icon bg-aqua"><i class="fa fa-cog fa-spin "></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Session</span>
                <span class="info-box-number" style="color:darkred; font-size:28px; font-family: fantasy">2024-25</span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box">
              <span class="info-box-icon bg-red"><i class="fa fa-birthday-cake"></i></span>

              <div class="info-box-content">
                <span class="info-box-text">Today's BirthDay</span>
                <span class="info-box-number">1</span>
              </div>
              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div> <!-- /.col -->

          <!-- fix for small devices only -->
          <div class="clearfix visible-sm-block"></div>

          <div class="col-md-3 col-sm-6 col-xs-12">
            <a href="index.php?opt=newEnquiry">
              <div class="info-box">
                <span class="info-box-icon bg-yellow"><i class="fa fa-commenting-o"></i></span>

                <div class="info-box-content">
                  <span class="info-box-text">Pending Enquiry</span>
                  <span class="info-box-number">9</span>
                </div>
                <!-- /.info-box-content -->
              </div>
            </a>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
          <div class="col-md-3 col-sm-6 col-xs-12">
            <div class="info-box">

              <span class="info-box-icon bg-green"><i class="fa fa-whatsapp"></i></span>
              <div class="info-box-content">
                <span class="info-box-number" style="color:green">WA Bal.: 8302 </span><span class="info-box-text">WA
                  Balance Validity:<br>01 Mar 2025</span>


              </div>

              <!-- /.info-box-content -->
            </div>
            <!-- /.info-box -->
          </div>
          <!-- /.col -->
        </div>
        <!-- Info boxes -->
        <div class="row">
          <div class="col-md-6">
            <div class="box box-primary">
              <div class="box-header with-border">
                <h3 class="box-title">Today's Collection</h3>

                <div class="box-tools pull-right">
                  <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                  </button>
                  <button type="button" class="btn btn-box-tool" data-widget="remove"><i
                      class="fa fa-times"></i></button>
                </div>
              </div>
            </div>
            <div class="box-body chart-responsive">
              <div class="chart" style="height: 300px;">
                <div class="info-box">
                  <span class="info-box-icon bg-green"><i class="fa fa-rupee"></i></span>

                  <div class="info-box-content" style="font-weight:bold; font-size:18px; color:green">
                    <table style="width:100%">
                      <tbody>
                        <tr>
                          <th>Cash </th>
                          <td> ₹ 7900</td>
                        </tr>
                        <tr>
                          <th>QR Code/UPI/Google/Phone Pay </th>
                          <td> ₹ 1350</td>
                        </tr>
                        <tr style="color:red !important">
                          <th>Total Collection </th>
                          <td> ₹ 9250</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                </div>

                <div class="info-box flex flex-wrap justify-center gap-5 p-5 h-96 overflow-auto">
                  <a class="bg-blue-500 text-white flex flex-col items-center justify-center text-center w-36 h-36 rounded-2xl shadow-lg transition transform hover:-translate-y-1 hover:shadow-2xl" href="index.php?opt=boxNewStudentAdd">
                    <span class="fa fa-user-circle text-4xl mb-2"></span>
                    New Admission
                  </a>
                  <a class="bg-green-500 text-white flex flex-col items-center justify-center text-center w-36 h-36 rounded-2xl shadow-lg transition transform hover:-translate-y-1 hover:shadow-2xl" href="index.php?opt=feeReceiptByID">
                    <span class="fa fa-rupee text-5xl mb-2"></span>
                    Fee By ID
                  </a>
                  <a class="bg-green-500 text-white flex flex-col items-center justify-center text-center w-36 h-36 rounded-2xl shadow-lg transition transform hover:-translate-y-1 hover:shadow-2xl" href="index.php?opt=listStudentForFee">
                    <span class="fa fa-rupee text-5xl mb-1"></span>
                    <span class="fa fa-search text-4xl"></span>
                    Fee By Search
                  </a>
                  <a class="bg-yellow-500 text-white flex flex-col items-center justify-center text-center w-36 h-36 rounded-2xl shadow-lg transition transform hover:-translate-y-1 hover:shadow-2xl" href="index.php?opt=listStudent">
                    <span class="fa fa-group text-5xl mb-2"></span>
                    Student List
                  </a>
                  <a class="bg-yellow-500 text-white flex flex-col items-center justify-center text-center w-36 h-36 rounded-2xl shadow-lg transition transform hover:-translate-y-1 hover:shadow-2xl" href="index.php?opt=studentMasterDetail">
                    <span class="fa fa-user text-5xl mb-2"></span>
                    Student Detail
                  </a>
                  <a class="bg-green-500 text-white flex flex-col items-center justify-center text-center w-36 h-36 rounded-2xl shadow-lg transition transform hover:-translate-y-1 hover:shadow-2xl" href="index.php?opt=feeReceiptBook">
                    <span class="fa fa-address-card-o text-5xl mb-2"></span>
                    Fee Receipt Book
                  </a>
                  <a class="bg-red-500 text-white flex flex-col items-center justify-center text-center w-36 h-36 rounded-2xl shadow-lg transition transform hover:-translate-y-1 hover:shadow-2xl" href="index.php?opt=reportFeePending">
                    <span class="fa fa-address-card-o text-5xl mb-2"></span>
                    Fee Pending Report
                  </a>
                  <a class="bg-green-500 text-white flex flex-col items-center justify-center text-center w-36 h-36 rounded-2xl shadow-lg transition transform hover:-translate-y-1 hover:shadow-2xl" href="index.php?opt=reportFeePayment">
                    <span class="fa fa-address-card-o text-5xl mb-2"></span>
                    Fee Payment Report
                  </a>
                  <a class="bg-red-500 text-white flex flex-col items-center justify-center text-center w-36 h-36 rounded-2xl shadow-lg transition transform hover:-translate-y-1 hover:shadow-2xl" href="index.php?opt=reportFeePendingdDemand">
                    <span class="fa fa-address-card-o text-5xl mb-2"></span>
                    Fee Demand Slip
                  </a>
                </div>

              </div>
            </div>
          </div>
          <!-- Student Class Data -->
          <div class="col-md-6">
            <div class="box box-danger">
              <div class="box-header with-border">

                <h3 class="box-title" style="color:red; font-weight: bold">Total Student : 280</h3>

                <div class="box-tools pull-right">
                  <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                  </button>
                  <button type="button" class="btn btn-box-tool" data-widget="remove"><i
                      class="fa fa-times"></i></button>
                </div>
              </div>

              <div class="box-body chart-responsive">
                <div class="chart" id="student-class-chart" style="height: 300px; position: relative;"><svg height="300"
                    version="1.1" width="649" xmlns="http://www.w3.org/2000/svg"
                    xmlns:xlink="http://www.w3.org/1999/xlink"
                    style="overflow: hidden; position: relative; top: -0.546875px;">
                    <desc style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);">Created with Raphaël 2.2.0</desc>
                    <defs style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></defs>
                    <path fill="none" stroke="#3c8dbc"
                      d="M324.5,243.33333333333331A93.33333333333333,93.33333333333333,0,0,0,416.3225622630706,166.72507610014486"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#3c8dbc" stroke="#ffffff"
                      d="M324.5,246.33333333333331A96.33333333333333,96.33333333333333,0,0,0,419.27400176438357,167.26266783193523L457.31477755908423,174.19162793056665A135,135,0,0,1,324.5,285Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#f56954"
                      d="M416.3225622630706,166.72507610014486A93.33333333333333,93.33333333333333,0,0,0,417.4734599880275,158.18821402784252"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#f56954" stroke="#ffffff"
                      d="M419.27400176438357,167.26266783193523A96.33333333333333,96.33333333333333,0,0,0,420.46189263049985,158.4514066215946L458.9794689112541,161.84366671884365A135,135,0,0,1,457.31477755908423,174.19162793056665Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#00a65a"
                      d="M417.4734599880275,158.18821402784252A93.33333333333333,93.33333333333333,0,0,0,415.63164857504984,129.84723991348258"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#00a65a" stroke="#ffffff"
                      d="M420.46189263049985,158.4514066215946A96.33333333333333,96.33333333333333,0,0,0,418.5608801363907,129.19947262498738L456.3154202603399,120.85047201771589A135,135,0,0,1,458.9794689112541,161.84366671884365Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#b51ca1"
                      d="M415.63164857504984,129.84723991348258A93.33333333333333,93.33333333333333,0,0,0,381.7336486450002,76.27469515904474"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#b51ca1" stroke="#ffffff"
                      d="M418.5608801363907,129.19947262498738A96.33333333333333,96.33333333333333,0,0,0,383.5733016371609,73.90495321772832L407.2843846472324,43.36161264076114A135,135,0,0,1,456.3154202603399,120.85047201771589Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#fdf814"
                      d="M381.7336486450002,76.27469515904474A93.33333333333333,93.33333333333333,0,0,0,317.81747031145704,56.9062037079116"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#fdf814" stroke="#ffffff"
                      d="M383.5733016371609,73.90495321772832A96.33333333333333,96.33333333333333,0,0,0,317.6026747143253,53.913903112808754L314.8341981290718,15.346473220372133A135,135,0,0,1,407.2843846472324,43.36161264076114Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#1575ca"
                      d="M317.81747031145704,56.9062037079116A93.33333333333333,93.33333333333333,0,0,0,285.1452660709616,65.36953250462513"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#1575ca" stroke="#ffffff"
                      d="M317.6026747143253,53.913903112808754A96.33333333333333,96.33333333333333,0,0,0,283.8802924803854,62.649267477988076L267.57618842406947,27.588073801332754A135,135,0,0,1,314.8341981290718,15.346473220372133Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#5e9e87"
                      d="M285.1452660709616,65.36953250462513A93.33333333333333,93.33333333333333,0,0,0,274.4211124320353,71.2395014549409"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#5e9e87" stroke="#ffffff"
                      d="M283.8802924803854,62.649267477988076A96.33333333333333,96.33333333333333,0,0,0,272.81143390306494,68.70791400170687L252.0644661963367,36.078564604468085A135,135,0,0,1,267.57618842406947,27.588073801332754Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#ff0000"
                      d="M274.4211124320353,71.2395014549409A93.33333333333333,93.33333333333333,0,0,0,260.5010340248028,82.06441679637497"
                      stroke-width="2" opacity="1" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 1;">
                    </path>
                    <path fill="#ff0000" stroke="#ffffff"
                      d="M272.81143390306494,68.70791400170687A96.33333333333333,96.33333333333333,0,0,0,258.4439244041714,79.88077305054416L228.50155103720417,48.09662519456245A140,140,0,0,1,249.38166864805288,31.859252182411353Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#40b324"
                      d="M260.5010340248028,82.06441679637497A93.33333333333333,93.33333333333333,0,0,0,254.51025424178653,88.25417747076526"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#40b324" stroke="#ffffff"
                      d="M258.4439244041714,79.88077305054416A96.33333333333333,96.33333333333333,0,0,0,252.2605838424154,86.26949031803986L223.26483202829837,60.68907812735689A135,135,0,0,1,231.93006707158975,51.73603143761379Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#632fc3"
                      d="M254.51025424178653,88.25417747076526A93.33333333333333,93.33333333333333,0,0,0,243.24089203691807,104.086293068896"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#632fc3" stroke="#ffffff"
                      d="M252.2605838424154,86.26949031803986A96.33333333333333,96.33333333333333,0,0,0,240.62899213810473,102.61049534611053L206.96450455339937,83.58910247465315A135,135,0,0,1,223.26483202829837,60.68907812735689Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#fff12d"
                      d="M243.24089203691807,104.086293068896A93.33333333333333,93.33333333333333,0,0,0,236.6496074877968,118.48143964958197"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#fff12d" stroke="#ffffff"
                      d="M240.62899213810473,102.61049534611053A96.33333333333333,96.33333333333333,0,0,0,233.82584487133312,117.46834306688996L197.43068225913464,104.41065377885963A135,135,0,0,1,206.96450455339937,83.58910247465315Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#2dcdff"
                      d="M236.6496074877968,118.48143964958197A93.33333333333333,93.33333333333333,0,0,0,232.9177210159945,132.0056317919497"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#2dcdff" stroke="#ffffff"
                      d="M233.82584487133312,117.46834306688996A96.33333333333333,96.33333333333333,0,0,0,229.9740049057943,131.42724138526236L192.03277504099202,123.97243169907009A135,135,0,0,1,197.43068225913464,104.41065377885963Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#9e9e9e"
                      d="M232.9177210159945,132.0056317919497A93.33333333333333,93.33333333333333,0,0,0,231.1765875489894,151.36080843974005"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#9e9e9e" stroke="#ffffff"
                      d="M229.9740049057943,131.42724138526236A96.33333333333333,96.33333333333333,0,0,0,228.17690643449262,151.4045487110174L189.51434984764535,151.96831220748112A135,135,0,0,1,192.03277504099202,123.97243169907009Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#8bc34a"
                      d="M231.1765875489894,151.36080843974005A93.33333333333333,93.33333333333333,0,0,0,233.4813212174667,170.65698970792056"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#8bc34a" stroke="#ffffff"
                      d="M228.17690643449262,151.4045487110174A96.33333333333333,96.33333333333333,0,0,0,230.55572082802814,171.32096437710373L192.84798247526436,179.87886011324224A135,135,0,0,1,189.51434984764535,151.96831220748112Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#ffeb3b"
                      d="M233.4813212174667,170.65698970792056A93.33333333333333,93.33333333333333,0,0,0,315.8658887634895,242.93311161403494"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#ffeb3b" stroke="#ffffff"
                      d="M230.55572082802814,171.32096437710373A96.33333333333333,96.33333333333333,0,0,0,315.58836375945884,245.92024734448606L312.0113748186188,284.4211078703005A135,135,0,0,1,192.84798247526436,179.87886011324224Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#ff9800"
                      d="M315.8658887634895,242.93311161403494A93.33333333333333,93.33333333333333,0,0,0,324.4706784690489,243.333328727518"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#ff9800" stroke="#ffffff"
                      d="M315.58836375945884,245.92024734448606A96.33333333333333,96.33333333333333,0,0,0,324.46973599126835,246.3333285794739L324.4575884998743,284.9999933380171A135,135,0,0,1,312.0113748186188,284.4211078703005Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path><text x="324.5"
                      y="140" text-anchor="middle" font-family="&quot;Arial&quot;" font-size="15px" stroke="none"
                      fill="#000000"
                      style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); text-anchor: middle; font-family: Arial; font-size: 15px; font-weight: 800;"
                      font-weight="800" transform="matrix(2.1212,0,0,2.1212,-363.8333,-169.303)"
                      stroke-width="0.4714285714285715">
                      <tspan dy="6" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);">5th</tspan>
                    </text><text x="324.5" y="160" text-anchor="middle" font-family="&quot;Arial&quot;" font-size="14px"
                      stroke="none" fill="#000000"
                      style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); text-anchor: middle; font-family: Arial; font-size: 14px;"
                      transform="matrix(1.9444,0,0,1.9444,-306.5681,-143.5556)" stroke-width="0.5142857142857143">
                      <tspan dy="5" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);">7</tspan>
                    </text>
                  </svg></div>
              </div>
              <!-- /.box-body -->
            </div>
          </div>

          <div class="col-md-4">
            <!-- Student Gender Chart -->
            <div class="box box-danger">
              <div class="box-header with-border">
                <h3 class="box-title" style="color:#1727a9; font-weight: bold">Boys : 245 / Girls 35</h3>

                <div class="box-tools pull-right">
                  <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                  </button>
                  <button type="button" class="btn btn-box-tool" data-widget="remove"><i
                      class="fa fa-times"></i></button>
                </div>
              </div>
              <div class="box-body chart-responsive">
                <div class="chart" id="boys-girls-chart" style="height: 300px; position: relative;"><svg height="300"
                    version="1.1" width="649" xmlns="http://www.w3.org/2000/svg"
                    xmlns:xlink="http://www.w3.org/1999/xlink"
                    style="overflow: hidden; position: relative; top: -0.546875px;">
                    <desc style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);">Created with Raphaël 2.2.0</desc>
                    <defs style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></defs>
                    <path fill="none" stroke="#3c8dbc"
                      d="M324.5,243.33333333333331A93.33333333333333,93.33333333333333,0,1,0,255.88829680939477,213.2735750246136"
                      stroke-width="2" opacity="1" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 1;">
                    </path>
                    <path fill="#3c8dbc" stroke="#ffffff"
                      d="M324.5,246.33333333333331A96.33333333333333,96.33333333333333,0,1,0,253.68292063541105,215.30736850754758L221.58244521409216,244.9103625369204A140,140,0,1,1,324.5,290Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#f56954"
                      d="M255.88829680939477,213.2735750246136A93.33333333333333,93.33333333333333,0,0,0,324.4706784690489,243.333328727518"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#f56954" stroke="#ffffff"
                      d="M253.68292063541105,215.30736850754758A96.33333333333333,96.33333333333333,0,0,0,324.46973599126835,246.3333285794739L324.4575884998743,284.9999933380171A135,135,0,0,1,225.25807217073174,241.52070673203036Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path><text x="324.5"
                      y="140" text-anchor="middle" font-family="&quot;Arial&quot;" font-size="15px" stroke="none"
                      fill="#000000"
                      style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); text-anchor: middle; font-family: Arial; font-size: 15px; font-weight: 800;"
                      font-weight="800" transform="matrix(2.1212,0,0,2.1212,-363.8333,-169.303)"
                      stroke-width="0.4714285714285715">
                      <tspan dy="6" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);">Boys</tspan>
                    </text><text x="324.5" y="160" text-anchor="middle" font-family="&quot;Arial&quot;" font-size="14px"
                      stroke="none" fill="#000000"
                      style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); text-anchor: middle; font-family: Arial; font-size: 14px;"
                      transform="matrix(1.9444,0,0,1.9444,-306.5728,-143.5556)" stroke-width="0.5142857142857143">
                      <tspan dy="5" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);">245</tspan>
                    </text>
                  </svg></div>
              </div>
              <!-- /.box-body -->
            </div>
          </div>
          
          <div class="col-md-4">
            <!-- Student Religion Chart -->
            <div class="box box-danger">
              <div class="box-header with-border">
                <h3 class="box-title" style="color:red; font-weight: bold">Religion Data</h3>

                <div class="box-tools pull-right">
                  <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                  </button>
                  <button type="button" class="btn btn-box-tool" data-widget="remove"><i
                      class="fa fa-times"></i></button>
                </div>
              </div>
              <div class="box-body chart-responsive">
                <div class="chart" id="religion-chart" style="height: 300px; position: relative;"><svg height="300"
                    version="1.1" width="649" xmlns="http://www.w3.org/2000/svg"
                    xmlns:xlink="http://www.w3.org/1999/xlink"
                    style="overflow: hidden; position: relative; top: -0.546875px;">
                    <desc style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);">Created with Raphaël 2.2.0</desc>
                    <defs style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></defs>
                    <path fill="none" stroke="#e91e63"
                      d="M324.5,243.33333333333331A93.33333333333333,93.33333333333333,0,1,0,279.11571611044724,231.55598008082296"
                      stroke-width="2" opacity="1" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 1;">
                    </path>
                    <path fill="#e91e63" stroke="#ffffff"
                      d="M324.5,246.33333333333331A96.33333333333333,96.33333333333333,0,1,0,277.6569355568545,234.17742229770658L256.42357416567086,272.3339701212345A140,140,0,1,1,324.5,290Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#009688"
                      d="M279.11571611044724,231.55598008082296A93.33333333333333,93.33333333333333,0,0,0,310.47824300803916,242.27405616948627"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#009688" stroke="#ffffff"
                      d="M277.6569355568545,234.17742229770658A96.33333333333333,96.33333333333333,0,0,0,310.02754367615466,245.24000797493403L304.2185300651995,283.4678312451498A135,135,0,0,1,258.8548750883255,267.9648997597618Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#2196f3"
                      d="M310.47824300803916,242.27405616948627A93.33333333333333,93.33333333333333,0,0,0,317.45452510455755,243.06703172772194"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#2196f3" stroke="#ffffff"
                      d="M310.02754367615466,245.24000797493403A96.33333333333333,96.33333333333333,0,0,0,317.22806341148976,246.05847203325584L314.3092238119493,284.6148137490264A135,135,0,0,1,304.2185300651995,283.4678312451498Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#3f51b5"
                      d="M317.45452510455755,243.06703172772194A93.33333333333333,93.33333333333333,0,0,0,324.47067846904883,243.333328727518"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#3f51b5" stroke="#ffffff"
                      d="M317.22806341148976,246.05847203325584A96.33333333333333,96.33333333333333,0,0,0,324.46973599126824,246.3333285794739L324.4575884998742,284.9999933380171A135,135,0,0,1,314.3092238119493,284.6148137490264Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path><text x="324.5"
                      y="140" text-anchor="middle" font-family="&quot;Arial&quot;" font-size="15px" stroke="none"
                      fill="#000000"
                      style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); text-anchor: middle; font-family: Arial; font-size: 15px; font-weight: 800;"
                      font-weight="800" transform="matrix(2.1212,0,0,2.1212,-363.8333,-169.303)"
                      stroke-width="0.4714285714285715">
                      <tspan dy="6" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);">Hindu</tspan>
                    </text><text x="324.5" y="160" text-anchor="middle" font-family="&quot;Arial&quot;" font-size="14px"
                      stroke="none" fill="#000000"
                      style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); text-anchor: middle; font-family: Arial; font-size: 14px;"
                      transform="matrix(1.9444,0,0,1.9444,-306.5728,-143.5556)" stroke-width="0.5142857142857143">
                      <tspan dy="5" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);">264</tspan>
                    </text>
                  </svg></div>
              </div>
              <!-- /.box-body -->
            </div>
          </div>
          <div class="col-md-4">
            <!-- Student Category Chart -->
            <div class="box box-danger">
              <div class="box-header with-border">
                <h3 class="box-title" style="color:red; font-weight: bold">Category Details</h3>
                <div class="box-tools pull-right">
                  <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="fa fa-minus"></i>
                  </button>
                  <button type="button" class="btn btn-box-tool" data-widget="remove"><i
                      class="fa fa-times"></i></button>
                </div>
              </div>
              <div class="box-body chart-responsive">
                <div class="chart" id="category-chart" style="height: 300px; position: relative;">
                  <svg height="300"
                    version="1.1" width="649" xmlns="http://www.w3.org/2000/svg"
                    xmlns:xlink="http://www.w3.org/1999/xlink"
                    style="overflow: hidden; position: relative; top: -0.546875px;">
                    <desc style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);">Created with Raphaël 2.2.0</desc>
                    <defs style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></defs>
                    <path fill="none" stroke="#40b324"
                      d="M324.5,243.33333333333331A93.33333333333333,93.33333333333333,0,1,0,231.16671232342745,150.0923178924191"
                      stroke-width="2" opacity="1" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 1;">
                    </path>
                    <path fill="#40b324" stroke="#ffffff"
                      d="M324.5,246.33333333333331A96.33333333333333,96.33333333333333,0,1,0,228.16671379096618,150.09528525324683L184.50006848514116,150.13847683862863A140,140,0,1,1,324.5,290Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#632fc3"
                      d="M231.16671232342745,150.0923178924191A93.33333333333333,93.33333333333333,0,0,0,296.6936233383917,239.0949859872253"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#632fc3" stroke="#ffffff"
                      d="M228.16671379096618,150.09528525324683A96.33333333333333,96.33333333333333,0,0,0,295.7998469456972,241.95875339395758L284.2800623287452,278.8695333029509A135,135,0,0,1,189.50006603924325,150.13353123724903Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#fff12d"
                      d="M296.6936233383917,239.0949859872253A93.33333333333333,93.33333333333333,0,0,0,313.42822616399025,242.67430569060315"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#fff12d" stroke="#ffffff"
                      d="M295.7998469456972,241.95875339395758A96.33333333333333,96.33333333333333,0,0,0,313.07234771926136,245.65312265922967L308.48546998720013,284.0467635881938A135,135,0,0,1,284.2800623287452,278.8695333029509Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path>
                    <path fill="none" stroke="#2dcdff"
                      d="M313.42822616399025,242.67430569060315A93.33333333333333,93.33333333333333,0,0,0,324.470678469049,243.333328727518"
                      stroke-width="2" opacity="0" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); opacity: 0;">
                    </path>
                    <path fill="#2dcdff" stroke="#ffffff"
                      d="M313.07234771926136,245.65312265922967A96.33333333333333,96.33333333333333,0,0,0,324.4697359912684,246.3333285794739L324.4575884998744,284.9999933380171A135,135,0,0,1,308.48546998720013,284.0467635881938Z"
                      stroke-width="3" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);"></path><text x="324.5"
                      y="140" text-anchor="middle" font-family="&quot;Arial&quot;" font-size="15px" stroke="none"
                      fill="#000000"
                      style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); text-anchor: middle; font-family: Arial; font-size: 15px; font-weight: 800;"
                      font-weight="800" transform="matrix(2.1212,0,0,2.1212,-363.8333,-169.303)"
                      stroke-width="0.4714285714285715">
                      <tspan dy="6" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);">General</tspan>
                    </text><text x="324.5" y="160" text-anchor="middle" font-family="&quot;Arial&quot;" font-size="14px"
                      stroke="none" fill="#000000"
                      style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0); text-anchor: middle; font-family: Arial; font-size: 14px;"
                      transform="matrix(1.9444,0,0,1.9444,-306.5728,-143.5556)" stroke-width="0.5142857142857143">
                      <tspan dy="5" style="-webkit-tap-highlight-color: rgba(0, 0, 0, 0);">215</tspan>
                    </text>
                  </svg>
                </div>
              </div>
              <!-- /.box-body -->
            </div>
          </div>

        </div>


        <script>
          $(function () {
            "use strict";



            //DONUT CHART
            var donut = new Morris.Donut({
              element: 'student-class-chart',
              resize: true,
              colors: ["#3c8dbc", "#f56954", "#00a65a", "#b51ca1", "#fdf814", "#1575ca", "#5e9e87", "#ff0000", "#40b324", "#632fc3", "#fff12d", "#2dcdff", "#9e9e9e", "#8bc34a", "#ffeb3b", "#ff9800", "#e91e63", "#009688", "#2196f3", "#3f51b5"],
              data: [
                { label: "Nursery", value: 69 }, { label: "LKG", value: 2 }, { label: "UKG", value: 13 }, { label: "1st", value: 33 }, { label: "2nd", value: 35 }, { label: "3rd", value: 16 }, { label: "4th", value: 4 }, { label: "5th", value: 7 }, { label: "6th", value: 2 }, { label: "7th", value: 8 }, { label: "8th", value: 6 }, { label: "9th", value: 5 }, { label: "10th", value: 8 }, { label: "11TH", value: 8 }, { label: "Demo", value: 62 }, { label: "B.A", value: 2 },
              ],
              hideHover: 'auto'
            });
            var donut = new Morris.Donut({
              element: 'boys-girls-chart',
              resize: true,
              colors: ["#3c8dbc", "#f56954", "#00a65a", "#b51ca1", "#fdf814", "#1575ca", "#5e9e87", "#ff0000", "#40b324", "#632fc3", "#fff12d", "#2dcdff", "#9e9e9e", "#8bc34a", "#ffeb3b", "#ff9800", "#e91e63", "#009688", "#2196f3", "#3f51b5"],
              data: [
                { label: "Boys", value: 245 }, { label: "Girls", value: 35 }
              ],
              hideHover: 'auto'
            });
            var donut = new Morris.Donut({
              element: 'religion-chart',
              resize: true,
              colors: ["#e91e63", "#009688", "#2196f3", "#3f51b5"],
              data: [
                { label: "Hindu", value: 264 }, { label: "Muslim", value: 14 }, { label: "Sikh", value: 1 }, { label: "Christian", value: 1 },
              ],
              hideHover: 'auto'
            });
            var donut = new Morris.Donut({
              element: 'category-chart',
              resize: true,
              colors: ["#40b324", "#632fc3", "#fff12d", "#2dcdff", "#9e9e9e", "#8bc34a", "#ffeb3b", "#ff9800", "#e91e63", "#009688", "#2196f3", "#3f51b5"],
              data: [
                { label: "General", value: 215 }, { label: "OBC", value: 56 }, { label: "Sc", value: 6 }, { label: "ST ", value: 3 },
              ],
              hideHover: 'auto'
            });
            //BAR CHART

          });
        </script>
      </section>
    </div>

<?php include('footer.php'); ?>
