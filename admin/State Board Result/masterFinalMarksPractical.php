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
    </script><!-- Main content -->
    <link rel="stylesheet" type="text/css" href="https://maucomputers.com/SMS/admin/plugins/facebox/facebox.css">
    <script language="javascript" src="https://maucomputers.com/SMS/admin/plugins/facebox/facebox.js"></script>
    <script language="javascript">
        $(document).ready(function() {
            $('a[rel*=facebox]').facebox();
        })
    </script> <!-- Main content for Table -->

    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">
                        <h3 class="box-title">Exam Mark for Class : </h3>
                        <form method="post" style="display:inline">
                            <select name="class" class="">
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
                            </select>&nbsp;&nbsp;
                            Section : <select name="section" class="">
                                <option value="1" selected="">A</option>
                                <option value="2">B</option>
                                <option value="3">C</option>
                            </select>&nbsp;&nbsp;
                            <input type="submit" class="btn btn-xs btn-primary" name="submit" value="Show Detail">
                            <input type="checkbox" checked="" name="grading" id="grading" value="yes"> With Grade
                            <select name="set_result_title" id="set_result_title" onchange="updateResultTitle()">

                                <option value="latterHead.jpg">Large Format</option>

                                <option value="latterHead_small.jpg">Small Format</option>




                            </select>


                            <script>
                                function updateResultTitle() {
                                    var result = $("#set_result_title").find(":selected").val();
                                    $.ajax({
                                        url: "include/resultBackend.php",
                                        type: "post",
                                        data: {
                                            action: 'set_result_title',
                                            value: result
                                        },
                                        success: function(data, status) {

                                        }
                                    });
                                }
                            </script>

                        </form>

                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script>
        $("#grading").click(function() {
            if ($("#grading").prop('checked') == true) {
                var value = 'yes';
            } else {
                var value = 'no';
            }

            $.ajax({
                url: "include/resultBackend.php",
                type: "post",
                data: {
                    action: 'set_state_grade',
                    value: value
                },
                success: function(data, status) {

                }
            });

        });
    </script>
    <script>
        $(document).ready(function() {
            /*
            $("#NewFormate").change(function(){
            	
            	var sid=$('#studentID').val();
            	$.ajax({
            		url:"include/voucherBackend.php",
            		type:"post",
            		data:{searchStudent:sid},
            		success:function(data,status){
            			if(data.includes("Warning")){
            				$('#studentDetail').html("Error, Invalid Student ID.. Check and input the correct ID");
            				$('#studentDetail').css("background-color", "#f2a6a6");
            			} else {
            				$('#studentDetail').html(data);	
            				$('#studentDetail').css("background-color", "#a6f2cb");
            			}
            			
            		}
            		});
            	
            });
            */
            $("#NewFormate").click(function() {
                if ($("#NewFormate").prop('checked') == true) {
                    var value = 'new';
                } else {
                    var value = 'old';
                }

                $.ajax({
                    url: "include/resultBackend.php",
                    type: "post",
                    data: {
                        action: 'set_formate',
                        value: value
                    },
                    success: function(data, status) {

                    }
                });

            });
            $("#TitleOn").click(function() {
                if ($("#TitleOn").prop('checked') == true) {
                    var value = 'yes';
                } else {
                    var value = 'no';
                }

                $.ajax({
                    url: "include/resultBackend.php",
                    type: "post",
                    data: {
                        action: 'set_title',
                        value: value
                    },
                    success: function(data, status) {

                    }
                });

            });
            $("#hcolor").change(function() {
                var hcolor = $("#hcolor").val();

                $.ajax({
                    url: "include/resultBackend.php",
                    type: "post",
                    data: {
                        action: 'hcolor',
                        value: hcolor
                    },
                    success: function(data, status) {}
                });

            });
            $("#tcolor").change(function() {
                var tcolor = $("#tcolor").val();

                $.ajax({
                    url: "include/resultBackend.php",
                    type: "post",
                    data: {
                        action: 'tcolor',
                        value: tcolor
                    },
                    success: function(data, status) {}
                });

            });
            $("#zcolor").change(function() {
                var zcolor = $("#zcolor").val();

                $.ajax({
                    url: "include/resultBackend.php",
                    type: "post",
                    data: {
                        action: 'zcolor',
                        value: zcolor
                    },
                    success: function(data, status) {}
                });

            });

            $("#SubjectFail").click(function() {

                if ($("#SubjectFail").prop('checked') == true) {
                    var value = 'Y';
                } else {
                    var value = 'N';
                }

                $.ajax({
                    url: "include/resultBackend.php",
                    type: "post",
                    data: {
                        action: 'set_subject_fail',
                        value: value
                    },
                    success: function(data, status) {

                    }
                });

            });
            $("#ResultPen").click(function() {

                if ($("#ResultPen").prop('checked') == true) {
                    var value = 'Y';
                } else {
                    var value = 'N';
                }

                $.ajax({
                    url: "include/resultPen.php",
                    type: "post",
                    data: {
                        action: 'set_pen',
                        value: value
                    },
                    success: function(data, status) {

                    }
                });

            });

            $("#logoWatermark").click(function() {
                if ($("#logoWatermark").prop('checked') == true) {
                    var value = 'yes';
                } else {
                    var value = 'no';
                }

                $.ajax({
                    url: "include/resultBackend.php",
                    type: "post",
                    data: {
                        action: 'set_logoWatermark',
                        value: value
                    },
                    success: function(data, status) {

                    }
                });

            });
            $("#resultDOB").click(function() {
                if ($("#resultDOB").prop('checked') == true) {
                    var value = 'yes';
                } else {
                    var value = 'no';
                }

                $.ajax({
                    url: "include/resultBackend.php",
                    type: "post",
                    data: {
                        action: 'resultDOB',
                        value: value
                    },
                    success: function(data, status) {

                    }
                });

            });
            $("#resultADDRESS").click(function() {
                if ($("#resultADDRESS").prop('checked') == true) {
                    var value = 'yes';
                } else {
                    var value = 'no';
                }

                $.ajax({
                    url: "include/resultBackend.php",
                    type: "post",
                    data: {
                        action: 'resultADDRESS',
                        value: value
                    },
                    success: function(data, status) {

                    }
                });

            });
            $("#resultMOBILE").click(function() {
                if ($("#resultMOBILE").prop('checked') == true) {
                    var value = 'yes';
                } else {
                    var value = 'no';
                }

                $.ajax({
                    url: "include/resultBackend.php",
                    type: "post",
                    data: {
                        action: 'resultMOBILE',
                        value: value
                    },
                    success: function(data, status) {

                    }
                });

            });
            $("#MeritByPercent").click(function() {

                if ($("#MeritByPercent").prop('checked') == true) {
                    var value = 'yes';
                } else {
                    var value = 'no';
                }

                $.ajax({
                    url: "include/resultBackend.php",
                    type: "post",
                    data: {
                        action: 'MeritByPercent',
                        value: value
                    },
                    success: function(data, status) {

                    }
                });

            });
            $("#resultREGNO").click(function() {
                if ($("#resultREGNO").prop('checked') == true) {
                    var value = 'yes';
                } else {
                    var value = 'no';
                }

                $.ajax({
                    url: "include/resultBackend.php",
                    type: "post",
                    data: {
                        action: 'resultREGNO',
                        value: value
                    },
                    success: function(data, status) {

                    }
                });

            });
            $("#resultGRADE").click(function() {
                if ($("#resultGRADE").prop('checked') == true) {
                    var value = 'yes';
                } else {
                    var value = 'no';
                }

                $.ajax({
                    url: "include/resultBackend.php",
                    type: "post",
                    data: {
                        action: 'resultGRADE',
                        value: value
                    },
                    success: function(data, status) {

                    }
                });

            });
            $("#resultSIGNATURE").click(function() {
                if ($("#resultSIGNATURE").prop('checked') == true) {
                    var value = 'yes';
                } else {
                    var value = 'no';
                }

                $.ajax({
                    url: "include/resultBackend.php",
                    type: "post",
                    data: {
                        action: 'resultSIGNATURE',
                        value: value
                    },
                    success: function(data, status) {

                    }
                });

            });
            $("#resultClassRank").click(function() {
                if ($("#resultClassRank").prop('checked') == true) {
                    var value = 'Y';
                } else {
                    var value = 'N`';
                }

                $.ajax({
                    url: "include/resultBackend.php",
                    type: "post",
                    data: {
                        action: 'resultClassRank',
                        value: value
                    },
                    success: function(data, status) {

                    }
                });

            });
        });
    </script>
</div>


<?php include('./footer.php'); ?>