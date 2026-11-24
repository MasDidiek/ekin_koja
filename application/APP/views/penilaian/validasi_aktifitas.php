<!doctype html>
<html class="no-js" lang="">
<!--<![endif]-->
<?php $this->load->view('master2/meta'); ?>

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
                                    <li><a href="#">Penilaian</a></li>
                                    <li class="active">Validasi Aktifitas</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="content">
           <?php $this->load->view('penilaian/main_content'); ?>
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
            "use strict";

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


                    var datee = calEvent.start;
                    var tanggal = datee._i;

                    $("#data_aktifitas").html("<div class='loader'></div> loading data..");

                    $.ajax({
                        type: 'POST',
                        url: 'https://ekinerja-puskesmascilincing.jakarta.go.id/penilaian/getInfoCuti',
                        data: "tanggal=" + tanggal + "&id_pegawai=" + id_pegawai,
                        success: function(msg) {
                            $("#data_aktifitas").html(msg);
                        }
                    })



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
                    $("#data_aktifitas").html("<div class='loader'></div> loading data..");

                    $.ajax({
                        type: 'POST',
                        url: 'https://ekinerja-puskesmascilincing.jakarta.go.id/penilaian/get_list_aktifitas',
                        data: "tanggal=" + date_get + "&id_pegawai=" + id_pegawai,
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
            "use strict";
            $.CalendarApp.init()
        }(window.jQuery);
    </script>




    <script src="<?php echo base_url(); ?>new_assets/js/main.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>




</body>

</html>