<!doctype html>
<html class="no-js" lang="">
<!--<![endif]-->
<?php $this->load->view('master2/meta'); ?>

<style>
    .list-aktifitas {
        background: #FFF;
        padding: 12px 8px;
        width: 99%;
        margin-top: 1px;
        border-bottom: 1px solid #DDD;
        border-left: 1px solid #DDD;
        border-right: 1px solid #DDD;
        display: none;
        max-height: 200px;
        overflow: auto;
    }

    .datalistaktifitas {
        display: block;
        cursor: pointer;
        color: #4E4E4E;
        font-size: 14px;
        border-bottom: 1px solid #EEE;
        padding: 5px;
    }

    .datalistaktifitas:hover {
        display: block;
        cursor: pointer;
        color: #175988;
        background: #F8F8F8;
    }

    .title-page {
        font-size: 20px;
        font-weight: bold;
        margin-bottom: 20px;
        color: green;
    }

    .info_del {
        background-color: #e8ffeb;
        color: green;
        padding: 5px;
        width: 300px;
        margin-top: 10px;
        display: none;
    }
</style>

<head>
</head>

<body>
    <!-- Left Panel -->
    <?php $this->load->view('master2/sidemenu'); ?>
    <!-- Left Panel -->
    <!-- Right Panel -->
    <div id="right-panel" class="right-panel">
        <?php $this->load->view('master2/topmenu'); ?>
        <!-- Header-->
        <?php

        $id_pegawai = $detPegawai[0]->id_pegawai;
        $nama = $detPegawai[0]->nama;

        $tahun         = $this->session->userdata('periode_tahun');
        $bulan         = $this->session->userdata('periode_bulan');

        //print_array($this->session->userdata);

        // $tahun = '2021';
        // $mo    = date('m');
        // $bulan = $mo - 1;
        $arrayBulan         = array_bulan();

        $periode       = $tahun . '-' . $bulan;
        $tgl_dari      = $periode . '-01';
        $day           = date('t', strtotime($tgl_dari));
        $tgl_sampai    = $periode . '-' . $day;

        $totalInputan = $this->master_model->countTotalInputKinerja($id_pegawai, $tgl_dari, $tgl_sampai);
        $jamkerja    = $this->master_model->getTotalJamkerjaPerbulan($bulan, $tahun);

        $persen = round(($totalInputan / $jamkerja) * 100);
        if ($persen > 100) {
            $width_persen = 100;
        } else {
            $width_persen = $persen;
        }


        $aktifitas_disetujui = $this->master_model->countTotalInputKinerja($id_pegawai, $tgl_dari, $tgl_sampai, 1);

        if ($totalInputan == 0) {
            $persenApprove = 0;
        } else {
            $persenApprove = round(($aktifitas_disetujui / $totalInputan) * 100);
        }


        //print_array($data_absen);

        ?>
        <div class="breadcrumbs">
            <div class="breadcrumbs-inner">
                <div class="row m-0">
                    <div class="col-sm-4">
                        <div class="page-header float-left">
                            <div class="page-title">
                                <h1> <?php echo '<strong>' . $nama . '</strong>';  ?></h1>
                            </div>

                        </div>
                    </div>
                    <div class="col-sm-8">
                        <div class="page-header float-right">
                            <div class="page-title">
                                <ol class="breadcrumb text-right">
                                    <li><a href="#">Dashboard</a></li>
                                    <li><a href="#">Kinerja</a></li>
                                    <li class="active"> Aktifitas</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="content">
            <div class="animated fadeIn">
                <div class="row">

                    <div class="col-lg-4">

                        <div class="card">

                            <div class="card-body">

                                <div class="calender-cont widget-calender">
                                    <div id="calendar"></div>
                                </div> <br>
                                <hr>


                                <div class="card-body">

                                    <h4>Periode Input </h4><br>
                                    <form method="post" name="search" action="<?php echo EKIN; ?>kinerja/change_date">

                                        <select name="periode_bulan" class="form-control" style="width:150px; float:left; margin:0 10px 0 0">
                                            <?php
                                            for ($b = 0; $b < 13; $b++) {
                                                if ($bulan == $b) {
                                                    $slc = 'selected="selected"';
                                                } else {
                                                    $slc = '';
                                                }
                                                echo ' <option value="' . $b . '" ' . $slc . '>' . $arrayBulan[$b] . '</option>';
                                            }
                                            ?>
                                        </select>
                                        <select name="periode_tahun" class="form-control" style="width:90px; float:left;  margin-right:5px">
                                            <?php
                                            for ($c = 2019; $c < 2025; $c++) {
                                                if ($tahun == $c) {
                                                    $sl = 'selected="selected"';
                                                } else {
                                                    $sl = '';
                                                }
                                                echo ' <option value="' . $c . '" ' . $sl . '>' . $c . '</option>';
                                            }
                                            ?>
                                        </select>

                                        <button type="submit" class="btn btn-primary">
                                            Submit
                                        </button>


                                    </form>

                                    <div class="clearfix"></div>
                                    <p>&nbsp;</p>
                                    <div class="progress-box progress-2">
                                        <h4 class="por-title">Total Input Kinerja</h4>
                                        <div class="por-txt"><?php echo rupiah($totalInputan); ?> Menit (<?php echo $persen; ?>%)</div>
                                        <div class="progress mb-2" style="height: 5px;">
                                            <div class="progress-bar bg-flat-color-3" role="progressbar" style="width: <?php echo $width_persen; ?>%;" aria-valuenow="<?php echo $width_persen; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>

                                    <div class="progress-box progress-1">
                                        <h4 class="por-title">Aktifitas Disetujui</h4>
                                        <div class="por-txt"><?php echo rupiah($aktifitas_disetujui); ?> Menit (<?php echo $persenApprove; ?>%)</div>
                                        <div class="progress mb-2" style="height: 5px;">
                                            <div class="progress-bar bg-flat-color-1" role="progressbar" style="width: <?php echo $persenApprove; ?>%;" aria-valuenow="<?php echo $persenApprove; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div>

                                    <a href="<?php echo base_url(); ?>kinerja/input_kinerja_hp" class="btn btn-info">
                                        Input Kinerja dari Handphone <i class="fa fa-mobile" aria-hidden="true"></i>
                                    </a>


                                    <!-- <div class="progress-box progress-2">
                                        <h4 class="por-title">Aktifitas Ditolak</h4>
                                        <div class="por-txt">99,658 Users (90%)</div>
                                        <div class="progress mb-2" style="height: 5px;">
                                            <div class="progress-bar bg-flat-color-4" role="progressbar" style="width: 90%;" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
                                        </div>
                                    </div> -->



                                </div>


                            </div>
                        </div>
                    </div>


                    <div class="col-lg-8">
                        <div class="card">

                            <div class="card-body" id="data_aktifitas">

                                Pilih tanggal

                            </div>
                        </div>
                    </div>

                    <div class="modal fade none-border" id="event-modal">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
                                    <h4 class="modal-title"><strong>Add New Event</strong></h4>
                                </div>
                                <div class="modal-body"></div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default waves-effect" data-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-success save-event waves-effect waves-light">Create event</button>
                                    <button type="button" class="btn btn-danger delete-event waves-effect waves-light" data-dismiss="modal">Delete</button>
                                </div>
                            </div>
                        </div>
                    </div>




                </div>
            </div><!-- .animated -->
        </div><!-- .content -->

        <div class="clearfix"></div>


        <?php $this->load->view('master2/footer'); ?>

    </div><!-- /#right-panel -->

    <!-- Right Panel -->

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/jquery@2.2.4/dist/jquery.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.14.4/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.1.3/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-match-height@0.7.2/dist/jquery.matchHeight.min.js"></script>


    <script src="https://cdn.jsdelivr.net/npm/moment@2.22.2/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@3.9.0/dist/fullcalendar.min.js"></script>



    <script>
        id_pegawai = '<?php echo $id_pegawai; ?>';

        ! function($) {
            // "use strict";

            var CalendarApp = function() {
                this.$body = $("body")
                this.$modal = $('#event-modal'),
                    this.$event = ('#external-events div.external-event'),
                    this.$calendar = $('#calendar'),
                    this.$saveCategoryBtn = $('.save-category'),
                    this.$categoryForm = $('#add-category form'),
                    this.$extEvents = $('#external-events'),
                    this.$calendarObj = null
            };


            /* on drop */
            CalendarApp.prototype.onDrop = function(eventObj, date) {
                    var $this = this;
                    // retrieve the dropped element's stored Event Object
                    var originalEventObject = eventObj.data('eventObject');
                    var $categoryClass = eventObj.attr('data-class');
                    // we need to copy it, so that multiple events don't have a reference to the same object
                    var copiedEventObject = $.extend({}, originalEventObject);
                    // assign it the date that was reported
                    copiedEventObject.start = date;
                    if ($categoryClass)
                        copiedEventObject['className'] = [$categoryClass];
                    // render the event on the calendar
                    $this.$calendar.fullCalendar('renderEvent', copiedEventObject, true);
                    // is the "remove after drop" checkbox checked?
                    if ($('#drop-remove').is(':checked')) {
                        // if so, remove the element from the "Draggable Events" list
                        eventObj.remove();
                    }
                },
                /* on click on event */
                CalendarApp.prototype.onEventClick = function(calEvent, jsEvent, view) {


                },
                /* on select */
                CalendarApp.prototype.onSelect = function(start, end, allDay) {


                    var date = new Date();
                    var d = date.getDate();
                    var m = date.getMonth();
                    var y = date.getFullYear();
                    var form = '';
                    var today = new Date($.now());

                    var date_get = new Date(start);

                    var tanggal = moment(date_get).format('YYYY-MM-DD');


                    //console.log(date_get);
                    $("#data_aktifitas").html("<div class='alert alert-warning'>loading data...</div>");

                    $.ajax({
                        type: 'POST',
                        url: 'https://ekinerja-puskesmascilincing.jakarta.go.id/kinerja/get_list_aktifitas',
                        data: "tanggal=" + tanggal + "&id_pegawai=" + id_pegawai,
                        success: function(msg) {
                            $("#data_aktifitas").html(msg);
                        }
                    })

                },
                CalendarApp.prototype.enableDrag = function() {
                    //init events
                    $(this.$event).each(function() {
                        // create an Event Object (http://arshaw.com/fullcalendar/docs/event_data/Event_Object/)
                        // it doesn't need to have a start or end
                        var eventObject = {
                            title: $.trim($(this).text()) // use the element's text as the event title
                        };
                        // store the Event Object in the DOM element so we can get to it later
                        $(this).data('eventObject', eventObject);
                        // make the event draggable using jQuery UI
                        $(this).draggable({
                            zIndex: 999,
                            revert: true, // will cause the event to go back to its
                            revertDuration: 0 //  original position after the drag
                        });
                    });
                }
            /* Initializing */
            CalendarApp.prototype.init = function() {
                    this.enableDrag();
                    /*  Initialize the calendar  */
                    var date = new Date();
                    var d = date.getDate();
                    var m = date.getMonth();
                    var y = date.getFullYear();
                    var form = '';
                    var today = new Date($.now());

                    var defaultEvents = <?php echo $dataInputKinerja; ?>;;


                    var $this = this;
                    $this.$calendarObj = $this.$calendar.fullCalendar({
                        slotDuration: '00:15:00',
                        /* If we want to split day time each 15minutes */
                        minTime: '08:00:00',
                        maxTime: '19:00:00',
                        defaultView: 'month',
                        handleWindowResize: true,
                        height: $(window).height() - 200,
                        header: {
                            left: 'prev,next today',
                            center: 'title',
                            right: 'month,agendaWeek,agendaDay'
                        },
                        events: defaultEvents,
                        editable: true,
                        droppable: true, // this allows things to be dropped onto the calendar !!!
                        eventLimit: true, // allow "more" link when too many events
                        selectable: true,
                        drop: function(date) {
                            $this.onDrop($(this), date);
                        },
                        select: function(start, end, allDay) {
                            $this.onSelect(start, end, allDay);
                        },
                        eventClick: function(calEvent, jsEvent, view) {
                            $this.onEventClick(calEvent, jsEvent, view);
                        }

                    });

                    //on new event
                    this.$saveCategoryBtn.on('click', function() {
                        var categoryName = $this.$categoryForm.find("input[name='category-name']").val();
                        var categoryColor = $this.$categoryForm.find("select[name='category-color']").val();
                        if (categoryName !== null && categoryName.length != 0) {
                            $this.$extEvents.append('<div class="external-event bg-' + categoryColor + '" data-class="bg-' + categoryColor + '" style="position: relative;"><i class="fa fa-move"></i>' + categoryName + '</div>')
                            $this.enableDrag();
                        }

                    });
                },

                //init CalendarApp
                $.CalendarApp = new CalendarApp, $.CalendarApp.Constructor = CalendarApp

        }(window.jQuery),

        //initializing CalendarApp
        function($) {
            // "use strict";
            $.CalendarApp.init()
        }(window.jQuery);
    </script>



    <script src="<?php echo base_url(); ?>new_assets/js/main.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script type="text/javascript" src="<?php echo NEW_JS_PATH; ?>jquery-clock-timepicker.js"></script>




</body>

</html>