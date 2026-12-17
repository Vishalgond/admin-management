<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>AdminLTE 2 | Dashboard</title>
    <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
    <!-- Bootstrap 3.3.2 -->
    <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
    <!-- FontAwesome 4.3.0 -->
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet"
        type="text/css" />
    <!-- Ionicons 2.0.0 -->
    <link href="http://code.ionicframework.com/ionicons/2.0.0/css/ionicons.min.css" rel="stylesheet" type="text/css" />
    <!-- Theme style -->
    <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
    <link href="dist/css/skins/_all-skins.min.css" rel="stylesheet" type="text/css" />
    <!-- iCheck -->
    <link href="plugins/iCheck/flat/blue.css" rel="stylesheet" type="text/css" />
    <!-- Morris chart -->
    <link href="plugins/morris/morris.css" rel="stylesheet" type="text/css" />
    <!-- jvectormap -->
    <link href="plugins/jvectormap/jquery-jvectormap-1.2.2.css" rel="stylesheet" type="text/css" />
    <!-- Date Picker -->
    <link href="plugins/datepicker/datepicker3.css" rel="stylesheet" type="text/css" />
    <!-- Daterange picker -->
    <link href="plugins/daterangepicker/daterangepicker-bs3.css" rel="stylesheet" type="text/css" />
    <!-- bootstrap wysihtml5 - text editor -->
    <link href="plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.tailwindcss.com"></script>

</head>

<body class="skin-blue">

    <div class="wrapper">

        <header class="main-header">
            <!-- Logo -->
            <a href="index.php" class="logo">
                <!-- mini logo for sidebar mini 50x50 pixels -->
                <span class="logo-mini"><b>D</b>S</span>
                <!-- logo for regular state and mobile devices -->
                <span class="logo-lg"><b>Digital </b>School</span>
            </a>
            <!-- Header Navbar: style can be found in header.less -->
            <nav class="navbar navbar-static-top">
                <!-- Sidebar toggle button-->

                <a href="index.php" class="sidebar-toggle" data-toggle="push-menu" role="button">
                    <span class="sr-only">Toggle navigation</span>
                </a>
                <div class="navbar-custom-menu">
                    <ul class="nav navbar-nav">

                        <!-- Messages: style can be found in dropdown.less-->

                        <li>
                            <a href="index.php" title="New Admission">
                                <i class="fa fa-user-circle text-white" alt="New Admission"></i>
                            </a>
                        </li>

                        <li>
                            <a href="index.php" title="Fee by ID">
                                <i class="fa fa-rupee text-white"></i>
                            </a>
                        </li>
                        <li>
                            <a href="listStudentForFee" title="Fee by Search">
                                <i class="fa fa-rupee text-white"></i> <i class="fa fa-search text-white"></i>
                            </a>
                        </li>
                        <li>
                            <a href="listStudent" title="Student List">
                                <i class="fa fa-group text-white"></i>
                            </a>
                        </li>
                        <li>
                            <a href="reportFeePending" title="Pending Report">
                                <i class="fa fa-list-alt text-white"></i>
                            </a>
                        </li>
                        <li class="dropdown notifications-menu">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" title="Account Vouchers">
                                <i class="fa fa-address-card-o text-yellow"></i>
                                <!--
                <span class="label label-warning">10</span>
                -->
                            </a>
                            <ul class="dropdown-menu">
                                <li class="header">Voucher Entries</li>
                                <li>

                                    <ul class="menu">
                                        <li>
                                            <a href="listStudentForFee">
                                                <i class="fa fa-address-card-o text-aqua"></i> Fee Receipt
                                            </a>
                                        </li>
                                        <li>
                                            <a href="voucherReceipt">
                                                <i class="fa fa-address-card-o text-green"></i> Other Receipt
                                            </a>
                                        </li>
                                        <li>
                                            <a href="voucherPayment">
                                                <i class="fa fa-address-card-o text-red"></i> Other Payment
                                            </a>
                                        </li>
                                        <li>
                                            <a href="voucherContra">
                                                <i class="fa fa-address-card-o text-blue"></i> Contra Entry
                                            </a>
                                        </li>
                                        <li>
                                            <a href="voucherJournal">
                                                <i class="fa fa-address-card-o text-red"></i> Journal Entry
                                            </a>
                                        </li>

                                    </ul>
                                </li>
                                <!--
                <li class="footer"><a href="#">View all</a></li>
                -->
                            </ul>
                        </li>

                        <li>
                            <a href="studentMasterDetail" title="Student Detail">
                                <i class="fa fa-user text-white"></i>
                            </a>
                        </li>
                        <li class="dropdown user user-menu">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <img src="images/logo.jpg" class="user-image" alt="User Image">
                                <span class="hidden-xs">Master Admin</span>
                            </a>
                            <ul class="dropdown-menu">

                                <li class="user-header">
                                    <img src="images/logo.jpg" class="img-circle" alt="User Image">

                                    <p>
                                        Master Admin <small>Master Admin</small>
                                    </p>
                                </li>

                                <li class="user-footer">
                                    <div class="pull-right">
                                        <a href="logOut.php" class="btn btn-danger btn-flat">Sign out</a>
                                    </div>
                                </li>
                            </ul>
                        </li>

                        <li>
                            <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>
        <!-- Left side column. contains the logo and sidebar -->
        <aside class="main-sidebar">
            <!-- sidebar: style can be found in sidebar.less -->
            <section class="sidebar" style="height: auto;">
                <!-- Sidebar user panel -->
                <div class="user-panel">
                    <div class="pull-left image">
                        <img src="images/logo.jpg" class="img-circle" alt="User Image">
                    </div>
                    <div class="pull-left info">
                        <p>Master Admin</p>
                        <a href="#"><i class="fa fa-circle text-success"></i> Master Admin</a>
                    </div>
                </div>
                <!-- /.search form -->
                <!-- sidebar menu: : style can be found in sidebar.less -->
                <div class="sidebar-form">
                    <div class="input-group">
                        <input type="text" name="q" class="form-control" placeholder="Search..." onkeyup="filter(this)">
                        <span class="input-group-btn">
                            <button type="submit" name="search" id="search-btn" class="btn btn-flat">
                                <i class="fa fa-search"></i>
                            </button>
                        </span>
                    </div>
                </div>
                <ul class="sidebar-menu tree" data-widget="tree" id="theList">


                    <li class="active"><a href="index.php"><i class="fa fa-dashboard"></i> Dashboard</a></li>
                    <li class=""><a href="listPendingTask"><i class="fa fa-dashboard"></i> Pending Task</a></li>
                    <li class="active"><a href="Database-Backup.php"><i class="fa fa-desktop"></i> Data Backup</a></li>
                    <li class="treeview">
                        <a href="#" style="background: green">
                            <i class="fa fa-whatsapp"></i>
                            <span>WhatsApp</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="WAManager.php" style="color: white; font-weight:bold"><i
                                        class="fa fa-whatsapp"></i>WhatsApp Connection</a></li>
                            <li><a href="reportWAPending.php" style="color: white; font-weight:bold"><i
                                        class="fa fa-whatsapp"></i>Pending WA Message</a></li>
                            <li><a href="WATempList.php" style="color: white; font-weight:bold"><i
                                        class="fa fa-whatsapp"></i>WhatsApp Bulk Template</a></li>
                            <li><a href="Attandance.php"
                                    style="color: white; font-weight:bold"><i class="fa fa-address-card-o"></i>Attendance</a></li>
                            <li><a href="WABirthday.php"><i class="fa fa-birthday-cake"></i>Birthday Message</a></li>
                            <li><a href="WASystemTemp.php" style="color: white; font-weight:bold"><i
                                        class="fa fa-whatsapp"></i>WhatsApp System Template</a></li>
                        </ul>
                    </li>

                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-desktop"></i>
                            <span>Website</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="websiteThemeManager.php"><i class="fa fa-desktop"></i>Website Theme</a></li>
                            <li><a href="bellSoundManager.php"><i class="fa fa-bell (alias)"></i>Bell Sound Manager</a></li>
                            <li><a href="websiteMainPage.php"><i class="fa fa-circle-o"></i>Main Page Text</a></li>
                            <li><a href="websiteNoticeBoard.php"><i class="fa fa-circle-o"></i> Notice Board</a></li>
                            <li><a href="websiteRulePage.php"><i class="fa fa-circle-o"></i> Rule Page</a></li>
                            <li><a href="marqueeManager.php"><i class="fa fa-user"></i>Message Scroll</a></li>
                            <li><a href="websiteInfoBox.php"><i class="fa fa-user"></i>Info Box Text</a></li>
                            <li><a href="MainPageAboutUS.php"><i class="fa fa-user"></i>Main Page About US</a></li>
                            <li><a href="websiteInfoBox.php"><i class="fa fa-user"></i>Course Section</a></li>
                            <li><a href="websiteCounter.php"><i class="fa fa-user"></i>Achievement Detail</a></li>
                            <li><a href="websiteCustomPage.php"><i class="fa fa-user"></i>Custom Page 1</a></li>
                            <li><a href="websiteCustomPage.php"><i class="fa fa-user"></i>Custom Page 2</a></li>
                            <li><a href="websiteCustomPage.php"><i class="fa fa-user"></i>Custom Page 3</a></li>
                            <li><a href="websiteCustomPage.php"><i class="fa fa-user"></i>Custom Page 4</a></li>
                            <li><a href="websiteBanner.php"><i class="fa fa-user"></i>Front Banner</a></li>
                            <li><a href="websiteSocialMediaPage.php"><i class="fa fa-circle-o"></i>Social Media Pages</a>
                            </li>
                        </ul>
                    </li>


                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-anchor"></i>
                            <span>Master Record</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="masterClass.php"><i class="fa fa-anchor"></i> Class</a></li>
                            <li><a href="masterSection.php"><i class="fa fa-anchor"></i> Section</a></li>
                            <li><a href="masterHouse.php"><i class="fa fa-anchor"></i> House</a></li>
                            <li><a href="masterCategory.php"><i class="fa fa-anchor"></i> Caste Category</a></li>
                            <li><a href="masterDiscount.php"><i class="fa fa-anchor"></i> Discount Category</a></li>
                            <li><a href="masterCast.php"><i class="fa fa-anchor"></i> Caste</a></li>
                            <li><a href="masterReligion.php"><i class="fa fa-anchor"></i> Religion</a></li>
                            <li><a href="masterTransport.php"><i class="fa fa-anchor"></i> Transport Management</a></li>
                            <li><a href="masterLedger.php"><i class="fa fa-anchor"></i> Account Ledger</a></li>
                            <li><a href="masterGroup.php"><i class="fa fa-anchor"></i> Account Group</a></li>
                            <li><a href="masterSubject.php"><i class="fa fa-anchor"></i> Subject</a></li>
                            <li><a href="masterSubject.php"><i class="fa fa-anchor"></i> Set Holiday</a></li>
                        </ul>
                    </li>

                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-address-card-o"></i>
                            <span>Student</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="listStudentADMIN.php"><i class="fa fa-address-card-o"></i>All Student</a></li>
                            <li><a href="listStudentADMINPhoto.php"><i class="fa fa-address-card-o"></i>Student List with
                                    Photo</a></li>
                            <li><a href="listStudentOpeningBalance.php"><i class="fa fa-address-card-o"></i>Student Opening
                                    Balance</a></li>
                            <li><a href="listStudentADMIN_Discount.php"><i class="fa fa-address-card-o"></i>Fee Discount
                                    List</a></li>
                            <li><a href="listStudentADMINOld.php"><i class="fa fa-address-card-o"></i>Old Student</a></li>
                            <li><a href="studentAdmitCardMaster.php"><i class="fa fa-address-card-o"></i>ID Card</a></li>
                            <li><a href="studentFeeCardMaster.php"><i class="fa fa-address-card-o"></i>Fee Card/Conveyance
                                    Pass</a></li>
                            <li><a href="listStudent_Advance_List.php"><i class="fa fa-address-card-o"></i>Student Advance
                                    List</a></li>
                            <li><a href="listStudentAdvanceList.php"><i class="fa fa-address-card-o"></i>Student List with
                                    Roll No</a></li>
                            <li><a href="listStudentFirstFeeList.php"><i class="fa fa-address-card-o"></i>First Fee Student
                                    List</a></li>
                            <li><a href="listStudentMotherAddress.php"><i class="fa fa-address-card-o"></i>All Student
                                    Advance List</a></li>
                            <li><a href="checkUpdateRollNo.php"><i class="fa fa-address-card-o"></i>Check / Update Roll
                                    No.</a></li>
                            <li><a href="bonafideCertificate.php"><i class="fa fa-address-card-o"></i>Bonafide
                                    Certificate</a></li>

                            <li><a href="listStudentADMIN_Remark.php"><i class="fa fa-address-card-o"></i>Student Remark
                                    List</a></li>
                        </ul>
                    </li>




                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-shopping-cart "></i>
                            <span>Stock Center</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="voucherSales.php"><i class="fa fa-shopping-cart "></i>Sales</a></li>
                            <li><a href="AccountSalesBook_Admin.php"><i class="fa fa-shopping-cart "></i>Sale Book</a></li>
                            <li><a href="voucherReceiptFromStudent.php"><i class="fa fa-shopping-cart "></i>Receive From
                                    Student</a></li>
                            <li><a href="AccountReceiptBook_Admin_.php"><i class="fa fa-shopping-cart "></i>Receipt Book</a>
                            </li>
                            <li><a href="voucherPurchase.php"><i class="fa fa-shopping-cart "></i>Purshase</a></li>
                            <li><a href="AccountPurchaseBook_Admin.php"><i class="fa fa-shopping-cart "></i>Purchase
                                    Book</a></li>
                            <li><a href="voucherPaymentToSupplier.php"><i class="fa fa-shopping-cart "></i>Payment To
                                    Supplier</a></li>
                            <li><a href="AccountPaymentBook_Admin_.php"><i class="fa fa-shopping-cart "></i>Payment Book</a>
                            </li>
                            <li><a href="voucherPurchaseReturn.php"><i class="fa fa-shopping-cart "></i>Purshase Return</a>
                            </li>
                            <li><a href="AccountPurchaseReturnBook_Admin.php"><i class="fa fa-shopping-cart "></i>Purchase
                                    Return Book</a></li>
                            <li><a href="voucherSaleReturn.php"><i class="fa fa-shopping-cart "></i>Sale Return</a></li>
                            <li><a href="AccountSaleReturnBook_Admin.php"><i class="fa fa-shopping-cart "></i>Sale Return
                                    Book</a></li>
                            <li><a href="masterUnit.php"><i class="fa fa-shopping-cart "></i>Unit</a></li>
                            <li><a href="masterItem.php"><i class="fa fa-shopping-cart "></i>Item Master</a></li>
                        </ul>
                    </li>




                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-shopping-cart "></i>
                            <span>Stock Reporting</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="voucherSetTitle.php"><i class="fa fa-shopping-cart "></i>Set Voucher Title</a></li>
                            <li><a href="ItemClosingStockAdmin.php"><i class="fa fa-shopping-cart "></i>Closing Stock</a> </li>
                            <li><a href="AccountClosingBalanceStudent.php"><i class="fa fa-shopping-cart "></i>Pending Student Payment</a></li>
                            <li><a href="ItemLowStockAdmin.php"><i class="fa fa-shopping-cart "></i>Low Stock</a></li>
                            <li><a href="AccountDayBook_Admin_.php"><i class="fa fa-book"></i> Ledger - All Entry</a></li>
                            <li><a href="AccountDayBook_Admin_Cash.php"><i class="fa fa-book"></i> Cash/Bank Book</a></li>
                            <li><a href="AccountDaySummery_Admin_.php"><i class="fa fa-book"></i> Day Summery</a></li>
                            <li><a href="AccountLedger_Inventory.php"><i class="fa fa-money"></i> Party Ledger </a></li>
                            <li><a href="StudentLedger_Inventory.php"><i class="fa fa-money"></i> Student Ledger </a></li>
                            <li><a href="ItemLedger_Inventory.php"><i class="fa fa-money"></i> Item Ledger </a></li>


                        </ul>
                    </li>


                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-mobile"></i>
                            <span>Online Mobile Classes</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="addVideoClassManager.php"><i class="fa fa-video-camera"></i>Video Class Manager</a> </li>
                            <li><a href="homeWorkManager.php"><i class="fa fa-video-camera"></i>Home Work</a></li>
                            <li><a href="listStudentPassword.php"><i class="fa fa-mobile"></i>Student Password List</a></li>
                            <li><a href="listStaffPassword.php"><i class="fa fa-mobile"></i>Staff Password List</a></li>
                            <li><a href="smsBulk_SendPassword.php"><i class="fa fa-mobile"></i>Student SMS Password</a></li>
                            <li><a href="smsBulk_SendPasswordStaff.php"><i class="fa fa-mobile"></i>Staff SMS Password</a> </li>
                            <li><a href="sendMobileNotification.php"><i class="fa fa-mobile"></i>Send Mobile Message</a> </li>
                            <li><a href="reportMobileNotification.php"><i class="fa fa-mobile"></i>Mobile Message Report</a> </li>
                        </ul>
                    </li>


                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-bus"></i>
                            <span>Transport</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="masterTransport.php"><i class="fa fa-street-view"></i>Transport Location</a></li>
                            <li><a href="masterTransportSession.php"><i class="fa fa-street-view"></i>Transport Session Wise</a></li>
                            <li><a href="masterVehicle.php"><i class="fa fa-bus"></i>Vehicle Detail</a></li>
                            <li><a href="newVehicle.php"><i class="fa fa-bus"></i>Add New Vehicle</a></li>
                            <li><a href="setTransportTitle.php"><i class="fa fa-bus"></i>Set Print Title</a></li>

                        </ul>
                    </li>

                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-mobile"></i>
                            <span>Time Table</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="MasterClassTeacher.php"><i class="fa fa-user"></i> Set Class Teacher</a></li>
                            <li><a href="masterPeriod.php"><i class="fa fa-users"></i> Period Timing </a></li>
                            <li><a href="listTimeTable.php"><i class="fa fa-files-o"></i> Time Table</a></li>
                            <li><a href="listTimeTable_Staff.php"><i class="fa fa-files-o"></i> Staff Time Table</a></li>
                        </ul>
                    </li>




                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-address-card-o"></i>
                            <span>Attendance</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">

                            <li><a href="attandanceRegister.php"><i class="fa fa-address-card-o"></i>Set Holiday</a></li>
                            <li><a href="attandanceRegisterAbsentList.php"><i class="fa fa-address-card-o"></i>Absent List</a></li>
                            <li><a href="attandanceRegisterClassSectionListNew.php"><i class="fa fa-address-card-o"></i>Attendance Report</a></li>
                            <li><a href="attandanceRegisterMonthly.php"><i class="fa fa-address-card-o"></i>Attendance Register</a></li>
                            <li><a href="attandanceRegisterMakeAttandance.php"><i class="fa fa-address-card-o"></i>Set / View Attendance</a></li>
                            <li><a href="masterAttandance.php"><i class="fa fa-address-card-o"></i>Annual Attendance for Result</a></li>

                        </ul>
                    </li>


                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-users"></i>
                            <span>Academic Setting</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="masterClass.php"><i class="fa fa-anchor"></i> Class</a></li>
                            <li><a href="masterSection.php"><i class="fa fa-anchor"></i> Section</a></li>
                            <li><a href="masterCast.php"><i class="fa fa-anchor"></i> Caste</a></li>
                            <li><a href="masterCategory.php"><i class="fa fa-anchor"></i> Caste Category</a></li>
                            <li><a href="masterReligion.php"><i class="fa fa-anchor"></i> Religion</a></li>


                        </ul>
                    </li>



                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-users"></i>
                            <span>Exam Result System</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="masterSubject.php"><i class="fa fa-anchor"></i>1)Subject</a></li>
                            <li><a href="masterExamName.php"><i class="fa fa-anchor"></i>2)Exam Name</a></li>
                            <li><a href="masterExamMarkingSystem.php"><i class="fa fa-anchor"></i>3)Marking System</a></li>
                            <li><a href="masterExamMarks.php"><i class="fa fa-anchor"></i>4)Add Exam Mark</a></li>
                            <li><a href="masterActivity.php"><i class="fa fa-anchor"></i>5)Add/Edit Activity Item</a></li>
                            <li><a href="masterFinalMarks.php"><i class="fa fa-anchor"></i>6)Make/Edit Final Result</a></li>
                            <li><a href="changeSignatureName.php"><i class="fa fa-anchor"></i>Set/Edit Signature</a></li>
                            <li><a href="masterExamGrade.php"><i class="fa fa-anchor"></i>Set/Edit Grade by %</a></li>
                            <li><a href="masterExamGradeScale.php"><i class="fa fa-anchor"></i>Set/Edit Grading</a></li>
                            <li><a href="masterExamSchedule.php"><i class="fa fa-anchor"></i>Set/Edit Exam Schedule</a></li>
                            <li><a href="setAbsentMark.php"><i class="fa fa-anchor"></i>Set Absent Text/Marka</a></li>
                            <li><a href="masterPrintAdmitCard.php"><i class="fa fa-anchor"></i>Exam Admit Card</a></li>
                            <li><a href="masterPrintDeskSlip.php"><i class="fa fa-anchor"></i>PRINT Desk Slip</a></li>
                            <li><a href="masterOldResults.php"><i class="fa fa-anchor"></i>PRINT OLD Results</a></li>
                            <li><a href="masterExamMarks_TransferBestNumber.php"><i class="fa fa-anchor"></i>Transfer Number : Best of 2 Exam</a></li>
                        </ul>
                    </li>


                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-users"></i>
                            <span>Term Result System</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="masterSetTermExam.php"><i class="fa fa-anchor"></i>Set Term Exam</a></li>
                            <li><a href="masterSetTermTitle.php"><i class="fa fa-anchor"></i>Set Term Title</a></li>
                            <li><a href="masterFinalMarks_Term1.php"><i class="fa fa-anchor"></i>Get Term 1 Result</a></li>
                            <li><a href="masterFinalMarks_Term2.php"><i class="fa fa-anchor"></i>Get Term 2 Result</a></li>
                            <li><a href="masterFinalMarks_Term_All.php"><i class="fa fa-anchor"></i>Get Final Result</a> </li>
                            <li><a href="masterCrossList_Term_All.php"><i class="fa fa-anchor"></i>Get Cross List</a></li>
                            <li><a href="masterAttandance.php"><i class="fa fa-address-card-o"></i>Annual Attendance for
                                    Result</a></li>
                        </ul>
                    </li>



                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-users"></i>
                            <span>Delhi MCD Result System</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="masterSetMCDExam.php"><i class="fa fa-anchor"></i>Set MCD Exam</a></li>
                            <li><a href="changeSignatureNameMCD.php"><i class="fa fa-anchor"></i>Edit Signature</a></li>
                            <li><a href="masterFinalMarks_MCD.php"><i class="fa fa-anchor"></i>Get MCD Result</a></li>
                        </ul>
                    </li>

                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-users"></i>
                            <span>Periodic Result System</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="masterSetPeriodicExam.php"><i class="fa fa-anchor"></i>Set Periodic Exam</a></li>
                            <li><a href="masterSetPeriodicTitle.php"><i class="fa fa-anchor"></i>Set Periodic Title</a></li>
                            <li><a href="masterExamMarks.php"><i class="fa fa-anchor"></i>Add Exam Mark</a></li>
                            <li><a href="masterPeriodicExamMarks.php"><i class="fa fa-anchor"></i>Add Periodic Exam Mark</a>
                            </li>
                            <li><a href="masterFinalMarksPeriodic_Term1.php"><i class="fa fa-anchor"></i>Get Term 1
                                    Result</a></li>

                        </ul>
                    </li>


                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-users"></i>
                            <span>State Board Result</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="masterExamType.php"><i class="fa fa-anchor"></i>0)Exam Type</a></li>
                            <li><a href="masterSubject.php"><i class="fa fa-anchor"></i>1)Subject</a></li>
                            <li><a href="masterExamName.php"><i class="fa fa-anchor"></i>2)Exam Name</a></li>
                            <li><a href="masterExamMarkingSystemPractical.php"><i class="fa fa-anchor"></i>3)Marking System</a></li>
                            <li><a href="masterExamMarksPractical.php"><i class="fa fa-anchor"></i>4)Add Exam Mark</a></li>
                            <li><a href="masterActivity.php"><i class="fa fa-anchor"></i>5)Add/Edit Activity Item</a></li>
                            <li><a href="masterFinalMarksPractical.php"><i class="fa fa-anchor"></i>6)Make/Edit Final Result</a></li>
                        </ul>
                    </li>

                    

                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-files-o"></i>
                            <span>Reports</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="reportClassList.php"><i class="fa fa-files-o"></i> Class List</a></li>
                            <li><a href="reportFeePending.php"><i class="fa fa-files-o"></i> Fee Pending Report (Class wise)</a></li>
                            <li><a href="reportFeePendingAll.php"><i class="fa fa-files-o"></i> Fee Pending Report (All Class)</a></li>
                            <li><a href="reportFeePendingSummary.php"><i class="fa fa-files-o"></i> Fee Pending Summary</a> </li>
                            <li><a href="reportFeePayment.php"><i class="fa fa-files-o"></i> Fee Payment Status</a></li>
                            <li><a href="reportAnnualCollection.php"><i class="fa fa-files-o"></i> Annual Collection Report</a></li>
                            <li><a href="reportTransport.php"><i class="fa fa-files-o"></i> Transport Report</a></li>
                            <li><a href="reportFeePendingdDemand.php"><i class="fa fa-files-o"></i> Fee Demand Slip</a></li>
                        </ul>
                    </li>

                

                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-wifi"></i>
                            <span>SMS System</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="reportFeePending.php"><i class="fa fa-wifi"></i>Send Fee Pending SMS</a></li>
                            <li><a href="SMSTempList1.php"><i class="fa fa-wifi"></i>Send Template SMS</a></li>
                            <li><a href="checkSMSBalance1.php"><i class="fa fa-wifi"></i>Check Balance</a></li>
                            <li><a href="newSMSTemplates_dlt.php"><i class="fa fa-wifi"></i>New SMS Templates</a></li>
                            <li><a href="SMSTempListDLT.php"><i class="fa fa-wifi"></i>SMS Templates List</a></li>
                            <li><a href="smsBirthdayNew.php"><i class="fa fa-birthday-cake"></i>Send Birthday SMS</a></li>
                        </ul>
                    </li>



                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-upload"></i>
                            <span>TC</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="addTC.php"><i class="fa fa-image (alias)"></i>Upload Scanned T.C.</a></li>
                            <li><a href="listStudent_Admin_ForTC.php"><i class="fa fa-image (alias)"></i>Search Old TC</a>                            </li>
                            <li><a href="makeTC_ByID.php"><i class="fa fa-image (alias)"></i>Generate T.C. From ID</a></li>
                            <li><a href="makeTC_ByRegNo.php"><i class="fa fa-image (alias)"></i>Generate T.C. From Reg.                                    No.</a></li>
                            <li><a href="listTC.php"><i class="fa fa-image (alias)"></i>T.C. List</a></li>
                            <li><a href="changeTCFormat.php"><i class="fa fa-image (alias)"></i>Change TC Format</a></li>
                            <li class="text-red"><a href="listStudent_Admin_ForTC_Admin.php"><i class="fa fa-image (alias)"></i>Edit T.C.</a></li>
                        </ul>
                    </li>

                    
                    
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-mobile"></i>
                            <span>Fee Section</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="listStudentForFee.php"><i class="fa fa-money"></i> Receive Fee</a></li>
                            <li><a href="feeReceiptByID.php"><i class="fa fa-money"></i> Receive Fee by ID</a></li>                                  Book</a></li>
                            <li><a href="feeReceiptBook.php"><i class="fa fa-money"></i> Fee Receipt Book All</a></li>
                            <li><a href="feeReceiptBookItem.php"><i class="fa fa-money"></i> Fee Item Receipt Report</a>                            </li>
                        </ul>
                    </li>

                    
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-book"></i>
                            <span>Account Books</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="AccountDayBook_Admin.php"><i class="fa fa-book"></i> Day Book</a></li>
                            <li><a href="AccountDaySummery_Admin.php"><i class="fa fa-book"></i> Day Summery</a></li>
                            <li><a href="feeReceiptBook.php"><i class="fa fa-money"></i> Receipt Book Fee </a></li>
                            <li><a href="AccountReceiptBook_Admin.php"><i class="fa fa-book"></i> Receipt Book Other</a>                            </li>
                            <li><a href="AccountPaymentBook_Admin.php"><i class="fa fa-book"></i> Payment Book</a></li>
                            <li><a href="AccountJournalBook_Admin.php"><i class="fa fa-book"></i> Journal Book</a></li>
                            <li><a href="saleryBook.php"><i class="fa fa-address-card-o"></i>Salary Book</a></li>
                            <li><a href="AccountContraBook_Admin.php"><i class="fa fa-book"></i> Contra Book</a></li>
                            <li><a href="AccountLedger.php"><i class="fa fa-book"></i> Ledger</a></li>
                            <li><a href="AccountTrailBalanceFixPeriod.php"><i class="fa fa-book"></i> Trail Balance                                    (Session)</a></li>
                            <li><a href="AccountTrailBalance.php"><i class="fa fa-book"></i> Trail Balance Session(All)</a>                            </li>
                            <li><a href="AccountProfitLoss.php"><i class="fa fa-book"></i> Profit &amp; Loss A/c</a></li>
                            <li><a href="AccountBalanceSheet.php"><i class="fa fa-book"></i> Balance Sheet</a></li>
                            <li><a href="masterCategory.php"><i class="fa fa-book"></i> Caste Category</a></li>
                            <li><a href="masterCast.php"><i class="fa fa-anchor"></i> Caste</a></li>
                            <li><a href="masterReligion.php"><i class="fa fa-book"></i> Religion</a></li>
                            <li><a href="masterTransport.php"><i class="fa fa-book"></i> Transport Management</a></li>
                            <li><a href="masterLedger.php"><i class="fa fa-book"></i> Account Ledger</a></li>
                            <li><a href="masterGroup.php"><i class="fa fa-book"></i> Account Group</a></li>

                        </ul>
                    </li>


                    
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-address-card-o"></i>
                            <span>Delete Fee</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="inputReceiptIDForDelete.php"><i class="fa fa-address-card-o"></i>Delete By Receipt                                    No</a></li>
                            <li><a href="inputStudentIDForDelete.php"><i class="fa fa-address-card-o"></i>Delete By Student                                    ID</a></li>


                        </ul>
                    </li>



                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-key"></i>
                            <span>Admin Control</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="changeUserName.php"><i class="fa fa-key"></i> Change User Name</a></li>
                            <li><a href="changePassword.php"><i class="fa fa-key"></i> Change Password</a></li>
                            <li><a href="changeMobile.php"><i class="fa fa-key"></i> Change Login Mobile</a></li>
                        </ul>
                    </li>


                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-money"></i>
                            <span>Fee Setting</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="feeReceiptBook.php"><i class="fa fa-money"></i> Fee Receipt Book</a></li>
                            <li><a href="masterFeeItem.php"><i class="fa fa-money"></i> Fee Item + Schedule</a></li>
                            <li><a href="masterFeePlan.php"><i class="fa fa-money"></i> Fee Plan (Amount)</a></li>
                            <li><a href="feeSetOptional.php"><i class="fa fa-money"></i> Optional Fee Item</a></li>
                            <li><a href="listStudentADMIN_Discount.php"><i class="fa fa-money"></i> Fee Discount for                                    Student</a></li>
                            <!--
              <li><a href="masterFeeLedger"><i class="fa fa-money"></i> Fee Master - Ledger</a></li>
              -->
                        </ul>
                    </li>


                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-address-card-o"></i>
                            <span>Staff</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="listStaffForSalery.php"><i class="fa fa-address-card-o"></i>Salary</a></li>
                            <li><a href="saleryBook.php"><i class="fa fa-address-card-o"></i>Salary Book</a></li>
                            <li><a href="boxNewStaffAdd.php"><i class="fa fa-user-plus"></i>New Staff</a></li>
                            <li><a href="listStaff.php"><i class="fa fa-address-card-o"></i>All Staff List</a></li>
                            <li><a href="listStaffAdvance.php"><i class="fa fa-address-card-o"></i>Staff Advance List</a>                            </li>
                            <li><a href="listOldStaff.php"><i class="fa fa-address-card-o"></i>Old Staff List</a></li>
                            <li><a href="masterStaffCategory.php"><i class="fa fa-commenting-o"></i>Staff Category</a></li>
                        </ul>
                    </li>

                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-key"></i>
                            <span>Session Setting</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="changeDefaultSession.php"><i class="fa fa-key"></i> Change Default Session</a></li>
                            <li><a href="changeDateInVoucher.php"><i class="fa fa-key"></i> Allow Voucher Date Change</a>                            </li>
                            <li><a href="makeNewSession.php"><i class="fa fa-key"></i> Create New Session</a></li>
                            <li><a href="listAllSession.php"><i class="fa fa-key"></i> Edit Session Detail</a></li>
                            <li><a href="promoteStudent.php"><i class="fa fa-key"></i> Promote Student</a></li>
                            <li><a href="promoteStudentErase.php"><i class="fa fa-key"></i>Remove Promoted Student</a></li>
                            <li><a href="promoteStudentSameSession.php"><i class="fa fa-key"></i> Promote - Mid Session</a>                           </li>
                            <li><a href="transferInSameClassStudent.php"><i class="fa fa-key"></i>Transfer In Same Class</a>                            </li>
                            <li><a href="promoteFeeItem.php"><i class="fa fa-key"></i> Fee Item Transfer</a></li>
                            <li><a href="promoteFee.php"><i class="fa fa-key"></i> Fee Plan Transfer</a></li>
                            <li><a href="promoteFeeDiscount.php"><i class="fa fa-key"></i> Student Fee Disc. Transfer</a>                          </li>
                            <li><a href="masterFeeItem.php"><i class="fa fa-key"></i> Fee Item</a></li>
                            <li><a href="masterFeePlan.php"><i class="fa fa-key"></i> Fee Plan</a></li>
                        </ul>
                    </li>
                    

                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-key"></i>
                            <span>Advance Control</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="changeClassOfStudent.php"><i class="fa fa-key"></i> Change Class/Section <br>                                    within session</a></li>
                            <li><a href="discontinueStudent.php"><i class="fa fa-key"></i> Discontinue Student</a></li>
                            <li><a href="discontinueStudentList.php"><i class="fa fa-key"></i> Discontinue Student List</a>                            </li>
                            <li><a href="boxStudentSetActive.php"><i class="fa fa-key"></i> Set Student Active</a></li>


                        </ul>
                    </li>

                    <li><a href="listStudentForFeeOldSession.php"><i class="fa fa-money"></i>Receive Old Session Fee</a>
                    </li>
<!-- ho gya hai  -->
                    <li class="treeview">
                        <a href="#">
                            <i class="fa fa-user-circle-o"></i>
                            <span>User Management</span>
                            <span class="pull-right-container">
                                <i class="fa fa-angle-left pull-right"></i>
                            </span>
                        </a>
                        <ul class="treeview-menu">
                            <li><a href="listUser.php"><i class="fa fa-user-circle-o"></i>Operator Manager</a></li>
                        </ul>
                    </li>


                </ul>
            </section>
            <!-- /.sidebar -->
        </aside>