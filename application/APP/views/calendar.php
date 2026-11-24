<!doctype html>
<html>

<head>

    <title>e-kinerja | Puskesmas Kecamatan Cilincing</title>
    <link rel="shortcut icon" href="https://i.imgur.com/QRAUqs9.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://code.jquery.com/jquery-3.6.0.js"></script>
    <script src="https://code.jquery.com/ui/1.13.1/jquery-ui.js"></script>
</head>


<style>
    * {
        box-sizing: border-box;
    }

    .maincontainer {
        width: 100%;
        background-color: #CCC;
    }

    ul {
        list-style-type: none;
    }

    body {
        font-family: Arial, Helvetica, sans-serif;
    }

    .month {
        padding: 25px;
        width: 500px;
        background: #FFF;
        text-align: center;
        border-bottom: 1px solid #CCC;
    }

    .month ul {
        margin: 0;
        padding: 0;
    }

    .month ul li {
        color: #333;
        font-size: 20px;
        text-transform: uppercase;
        letter-spacing: 3px;
    }

    .month .prev {
        float: left;
        padding-top: 10px;
    }

    .month .next {
        float: right;
        padding-top: 10px;

    }

    .weekdays {
        margin: 0;
        padding: 10px 0;
        background-color: cornflowerblue;
        width: 500px;
    }

    .weekdays li {
        display: inline-block;
        width: 13.5%;
        color: #FFF;
        text-align: center;
        font-weight: bold;
        background-color: cornflowerblue;
    }

    .days {
        padding: 10px 0;
        background: #FFF;
        margin: 0;
        width: 500px;
    }

    .month_before {
        color: #999;
        font-weight: 100;
    }

    .days li {
        list-style-type: none;
        display: inline-block;
        width: 13.5%;
        text-align: center;
        margin-bottom: 5px;
        font-size: 14px;
        color: #333;
        padding-top: 10px;
        background-color: #FFF;
        font-weight: bold;
        cursor: pointer;
    }


    .days li:hover {
        background-color: #FFF;
        color: #1abc9c;
    }

    .active {
        padding: auto;
        color: #1abc9c !important;
        background-color: #CCC;
    }

    .num-kinerja {
        font-size: 12px;
        font-weight: 300;
        background-color: orange;
        color: #FFF;
        padding: 1px 7px;
        border-radius: 5px;
        display: block;

    }

    .disabled_date {
        color: lightsalmon !important;
        cursor: default;
        font-weight: 200;
    }

    /* Add media queries for smaller screens */
    @media screen and (max-width:720px) {
        .month {
            padding: 70px 25px;
            width: 100%;
            text-align: center;
        }

        .weekdays li,
        .days li {
            width: 13.1%;
        }
    }

    @media screen and (max-width: 420px) {
        .month {
            padding: 25px;
            width: 100%;
            text-align: center;
        }

        .weekdays {
            margin: 0;
            padding: 10px 0;
            width: 100%;
            background-color: #FFF;
        }

        .weekdays li {
            display: inline-block;
            width: 13.5%;
            color: #666;
            text-align: center;
            border: none;
            font-weight: bold;
        }

        .days {
            padding: 10px 0;
            margin: 0;
            width: 100%;

        }


        .weekdays li,
        .days li {
            width: 13.2%;
            background-color: #FFF;
        }

        .days li .active {
            padding: 2px;
        }


    }

    @media screen and (max-width: 290px) {

        .weekdays li,
        .days li {
            width: 12.2%;
        }
    }
</style>

<?php

$datenow = date('d');

$bulan = $this->session->userdata('bulan');
$tahun = $this->session->userdata('tahun');

if ($bulan == '') {
    $bulan   = date('m');
    $tahun   = date('Y');
}

$prev_month = $bulan - 1;
$next_month = $bulan + 1;


$periode = $tahun . '-' . $bulan;

$prev = date('Y-m', strtotime($tahun . '-' . $prev_month));
$next = date('Y-m', strtotime($tahun . '-' . $next_month));

$format_periode = date('M Y', strtotime($periode));


$lastDatePrevMonth = date('t', strtotime($prev));


$lastDate = date('t', strtotime($periode)) + 1;
//echo 'hari terakhir' . $lastDatePrevMonth;

$firstDate = $periode . '-01';
$firstDay  = date('N', strtotime($firstDate)) - 1;

$date0      = $lastDatePrevMonth - $firstDay;
$dateBefore = $date0 + 1;

// echo $firstDay;

?>


<body>
    <div class="maincontainer">
        <div class="calendar">
            <div class="month">
                <ul>
                    <li class="prev"><a href="<?php echo base_url(); ?>kinerja/ubah_periode/<?php echo $prev; ?>"> &#10094;</a></li>
                    <li class="next"> <a href="<?php echo base_url(); ?>kinerja/ubah_periode/<?php echo $next; ?>">&#10095;</a></li>
                    <li>
                        <?php echo date('M', strtotime($periode)); ?><br>
                        <span style="font-size:18px"><?php echo  $tahun; ?></span>
                    </li>
                </ul>
            </div>

            <ul class="weekdays">
                <li>Mo</li>
                <li>Tu</li>
                <li>We</li>
                <li>Th</li>
                <li>Fr</li>
                <li>Sa</li>
                <li>Su</li>
            </ul>

            <ul class="days">

                <?php

                for ($b = 0; $b < $firstDay; $b++) {

                    echo '<li><span class="month_before">' . $dateBefore . '</span>  <br> &nbsp;</li> ';

                    $dateBefore = $dateBefore + 1;
                }


                $tgl_now = date('Y-m-d');

                $dataAktifitas =  $this->Kinerja_model->getVolumePerhari(1, $tahun, $bulan);

                //print_array($dataAktifitas);


                for ($a = 1; $a < $lastDate; $a++) {


                    $date    = $periode . '-' . $a;
                    $formatDate = format_db($date);

                    //  $num = $this->Kinerja_model->getVolumePerhari(1, $formatDate);
                    $num =  0;
                    for ($i = 0; $i < count($dataAktifitas); $i++) {
                        $tgl = $dataAktifitas[$i]->tgl;

                        $waktu = $dataAktifitas[$i]->waktu;
                        $volume = $dataAktifitas[$i]->volume;
                        $status = $dataAktifitas[$i]->status;

                        $total_input = $waktu * $volume;

                        if ($formatDate == $tgl) {
                            $num = $num + $total_input;
                        }
                    }







                    if ($datenow == $a) {
                        echo '<li class="active"><span >' . $a . '</span>  <br> <span class="num-kinerja">' . $num . '</span> </li> ';
                    } else {

                        if ($formatDate > $tgl_now) {
                            echo '<li class="disabled_date">' . $a . ' <br> &nbsp;</li>   ';
                        } else {

                            if ($num == 0) {
                                echo '<li class="tgl_input" id="' . $formatDate . '">' . $a . '<br> &nbsp;</li>   ';
                            } else {
                                echo '<li class="tgl_input" id="' . $formatDate . '">' . $a . ' <br> <span class="num-kinerja">' . $num . '</span></li>   ';
                            }
                        }
                    }
                }

                ?>

            </ul>
        </div>

        <div class="kinerja">

            ini kinerja
        </div>




        <!-- <br> <span class="num-kinerja">'.$num.'</span>-->
    </div>
</body>


<script>
    $(document).ready(function() {
        $(".tgl_input").click(function() {

            var tgl = $(this).attr("id");

            alert(tgl);
        });

    });
</script>

</html>