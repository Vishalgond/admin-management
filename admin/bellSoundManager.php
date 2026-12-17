<?php include './header.php'; ?>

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
    </script>
    <!-- Main content for Table -->
    <section class="content">
        <div class="row">
            <div class="col-xs-12">
                <div class="box">
                    <div class="box-header">
                        <a href="index.php?opt=bellSoundManager_TimeManager" class="btn btn-sm btn-success">Bell Time</a>
                        <a href="index.php?opt=bellSoundManager_AudioManager" class="btn btn-sm btn-success">Bell Sound</a>
                        <a href="include/FBox_BellSetHoliday.php" rel="facebox"> <button type="button" class="btn btn-sm btn-success">Set Holiday</button> </a>

                    </div>
                    <!-- /.box-header -->
                    <div class="box-body">
                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>TIME</th>
                                    <th>Sun</th>
                                    <th>Mon</th>
                                    <th>Tue</th>
                                    <th>Web</th>
                                    <th>Thu</th>
                                    <th>Fri</th>
                                    <th>Sat</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>

                                    <td>00:58:00</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=7&amp;day=0" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 3</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=7&amp;day=1" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 3</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=7&amp;day=2" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 3</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=7&amp;day=3" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 3</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=7&amp;day=4" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 3</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=7&amp;day=5" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 3</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=7&amp;day=6" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 3</td>

                                </tr>
                                <tr>

                                    <td>00:59:00</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=8&amp;day=0" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 4</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=8&amp;day=1" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 4</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=8&amp;day=2" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 4</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=8&amp;day=3" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 4</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=8&amp;day=4" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 4</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=8&amp;day=5" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 4</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=8&amp;day=6" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 4</td>

                                </tr>
                                <tr>

                                    <td>01:00:00</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=3&amp;day=0" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 2</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=3&amp;day=1" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 2</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=3&amp;day=2" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 2</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=3&amp;day=3" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 2</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=3&amp;day=4" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 2</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=3&amp;day=5" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 2</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=3&amp;day=6" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 2</td>

                                </tr>
                                <tr>

                                    <td>12:55:00</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=9&amp;day=0" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Lunch</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=9&amp;day=1" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Lunch</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=9&amp;day=2" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Lunch</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=9&amp;day=3" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Lunch</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=9&amp;day=4" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Lunch</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=9&amp;day=5" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Lunch</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=9&amp;day=6" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Lunch</td>

                                </tr>
                                <tr>

                                    <td>13:00:00</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=6&amp;day=0" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 5</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=6&amp;day=1" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 5</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=6&amp;day=2" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 5</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=6&amp;day=3" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 5</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=6&amp;day=4" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 5</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=6&amp;day=5" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 5</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=6&amp;day=6" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 5</td>

                                </tr>
                                <tr>

                                    <td>13:22:00</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=10&amp;day=0" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 1</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=10&amp;day=1" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 1</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=10&amp;day=2" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 1</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=10&amp;day=3" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 1</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=10&amp;day=4" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 1</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=10&amp;day=5" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 1</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=10&amp;day=6" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Period 1</td>

                                </tr>
                                <tr>

                                    <td>17:08:00</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=5&amp;day=0" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Assembly Announcement</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=5&amp;day=1" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Assembly Announcement</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=5&amp;day=2" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Assembly Announcement</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=5&amp;day=3" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Assembly Announcement</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=5&amp;day=4" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Assembly Announcement</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=5&amp;day=5" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Assembly Announcement</td>
                                    <td><a href="include/FBox_BellSetForWeekAdd.php?time=5&amp;day=6" rel="facebox"> <button type="button" class="btn btn-xs btn-success">E</button> </a>Assembly Announcement</td>

                                </tr>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>TIME</th>
                                    <th>Sun</th>
                                    <th>Mon</th>
                                    <th>Tue</th>
                                    <th>Web</th>
                                    <th>Thu</th>
                                    <th>Fri</th>
                                    <th>Sat</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>


</div>

<?php include './footer.php'; ?>