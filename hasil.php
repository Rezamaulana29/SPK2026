<?php 
session_start();
include('koneksi.php');

// Menangkap nilai bobot dari form (Default 1 jika diakses langsung)
$W1 = $_POST['harga'] ?? 1;
$W2 = $_POST['ram'] ?? 1;
$W3 = $_POST['memori'] ?? 1;
$W4 = $_POST['processor'] ?? 1;
$W5 = $_POST['kamera'] ?? 1;

//Pembagi Normalisasi
function pembagiNM($matrik){
    for($i=0;$i<5;$i++){
        $pangkatdua[$i] = 0;
        for($j=0;$j<sizeof($matrik);$j++){
            $pangkatdua[$i] = $pangkatdua[$i] + pow($matrik[$j][$i],2);
        }
        $pembagi[$i] = sqrt($pangkatdua[$i]);
    }
    return $pembagi;
}

//Normalisasi
function Transpose($squareArray) {
    if ($squareArray == null) { return null; }
    $rotatedArray = array();
    $r = 0;

    foreach($squareArray as $row) {
        $c = 0;
        if (is_array($row)) {
            foreach($row as $cell) { 
                $rotatedArray[$c][$r] = $cell;
                ++$c;
            }
        }
        else $rotatedArray[$c][$r] = $row;
        ++$r;
    }
    return $rotatedArray;
}

function JarakIplus($aplus,$bob){
    $dplus = array();
    for ($i=0;$i<sizeof($bob);$i++) {
        $dplus[$i] = 0;
        for($j=0;$j<sizeof($aplus);$j++){
            $dplus[$i] = $dplus[$i] + pow(($aplus[$j] - $bob[$i][$j]),2);
        }
        $dplus[$i] = round(sqrt($dplus[$i]),4);
    }
    return $dplus;
}

?>
<!DOCTYPE html>
<html>
<head>
    
    <title>Sistem Pendukung Keputusan Pemilihan Smartphone</title>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link type="text/css" rel="stylesheet" href="assets/css/materialize.css"  media="screen,projection"/>
    <link rel="stylesheet" href="assets/css/table.css">
    <link rel="stylesheet" href="assets/css/style.css">

    <link rel="apple-touch-icon" sizes="76x76" href="assets/image/apple-icon.png">  <link rel="icon" type="image/png" sizes="96x96" href="assets/image/favicon.png">

    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
    <script type="text/javascript" src="assets/js/materialize.js"></script>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
</head>

<body>
    <div class="navbar-fixed">
        <nav>
            <div class="container">

                <div class="nav-wrapper">
                    <ul class="left" style="margin-left: -52px;">
                        <li><a href="index.php">HOME</a></li>
                        <li><a href="rekomendasi.php">REKOMENDASI</a></li>
                        <li><a href="daftar_hp.php">DAFTAR SMARTPHONE</a></li>
                        <li><a class="active" href="hasil.php">PERHITUNGAN</a></li>
                        <li><a href="#about">TENTANG</a></li>
                    </ul>
                </div>

            </div>
        </nav>
    </div>
    <!-- Body Start -->

    <div style="background-color: #efefef">
        <div class="container">
            <div class="section-card" style="padding: 20px 0px">

                <center>
                    <h4 class="header" style="margin-left: 24px; margin-bottom: 0px; margin-top: 24px; color: #635c73;">HASIL REKOMENDASI SMARTPHONE</h4>
                </center>
                <ul>
                    <li>
                        <div class="row">
                            <div class="card">
                                <div class="card-content">
                                    <h5 style="margin-bottom: 16px; margin-top: -6px;">Matrik Smartphone</h5>
                                    <table class="responsive-table">

                                        <thead style="border-top: 1px solid #d0d0d0;">
                                            <tr>
                                                <th><center>Alternatif</center></th>
                                                <th><center>C1 (Cost)</center></th>
                                                <th><center>C2 (Benefit)</center></th>
                                                <th><center>C3 (Benefit)</center></th>
                                                <th><center>C4 (Benefit)</center></th>
                                                <th><center>C5 (Benefit)</center></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $query=mysqli_query($selectdb,"SELECT * FROM data_hp");
                                            $no=1;
                                            
                                            // Array tambahan untuk menyimpan nama HP agar menghindari error ID yang lompat
                                            $array_nama_hp = array();

                                            while ($data_hp=mysqli_fetch_array($query)) {
                                                $array_nama_hp[] = $data_hp['nama_hp']; // Simpan nama HP
                                                // Dikembalikan ke penulisan yang benar: processor_angka
                                                $Matrik[$no-1]=array($data_hp['harga_angka'],$data_hp['ram_angka'],$data_hp['memori_angka'],$data_hp['processor_angka'],$data_hp['kamera_angka'] );
                                                ?>
                                                <tr>
                                                    <td><center><?php echo "A" . $no; ?></center></td>
                                                    <td><center><?php echo $data_hp['harga_angka']; ?></center></td>
                                                    <td><center><?php echo $data_hp['ram_angka']; ?></center></td>
                                                    <td><center><?php echo $data_hp['memori_angka']; ?></center></td>
                                                    <td><center><?php echo $data_hp['processor_angka']; ?></center></td>
                                                    <td><center><?php echo $data_hp['kamera_angka']; ?></center></td>
                                                </tr>
                                                <?php
                                                $no++;
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </li>
                </ul>

                <center>
                    <h4 class="header" style="margin-left: 24px; margin-bottom: 0px; margin-top: 24px; color: #635c73;">Matriks ternormalisasi, R:</h4>
                </center>
                <ul>
                    <li>
                        <div class="row">
                            <div class="card">
                                <div class="card-content">
                                    <h5 style="margin-bottom: 16px; margin-top: -6px;">Matriks Normalisasi "R"</h5>
                                    <table class="responsive-table">

                                        <thead style="border-top: 1px solid #d0d0d0;">
                                            <tr>
                                                <th><center>Alternatif</center></th>
                                                <th><center>C1 (Cost)</center></th>
                                                <th><center>C2 (Benefit)</center></th>
                                                <th><center>C3 (Benefit)</center></th>
                                                <th><center>C4 (Benefit)</center></th>
                                                <th><center>C5 (Benefit)</center></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $query=mysqli_query($selectdb,"SELECT * FROM data_hp");
                                            $no=1;
                                            $pembagiNM=pembagiNM($Matrik);
                                            while ($data_hp=mysqli_fetch_array($query)) {

                                                // Dikembalikan ke penulisan yang benar: processor_angka
                                                $MatrikNormalisasi[$no-1]=array(
                                                    $data_hp['harga_angka']/$pembagiNM[0],
                                                    $data_hp['ram_angka']/$pembagiNM[1],
                                                    $data_hp['memori_angka']/$pembagiNM[2],
                                                    $data_hp['processor_angka']/$pembagiNM[3],
                                                    $data_hp['kamera_angka']/$pembagiNM[4]
                                                );

                                                    ?>
                                                    <tr>
                                                        <td><center><?php echo "A" . $no; ?></center></td>
                                                        <td><center><?php echo round($data_hp['harga_angka']/$pembagiNM[0],6); ?></center></td>
                                                        <td><center><?php echo round($data_hp['ram_angka']/$pembagiNM[1],6); ?></center></td>
                                                        <td><center><?php echo round($data_hp['memori_angka']/$pembagiNM[2],6); ?></center></td>
                                                        <td><center><?php echo round($data_hp['processor_angka']/$pembagiNM[3],6); ?></center></td>
                                                        <td><center><?php echo round($data_hp['kamera_angka']/$pembagiNM[4],6); ?></center></td>
                                                    </tr>
                                                    <?php
                                                    $no++;
                                                }
                                                ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>

                    <center>
                        <h4 class="header" style="margin-left: 24px; margin-bottom: 0px; margin-top: 24px; color: #635c73;">BOBOT (W)</h4>
                    </center>
                    <ul> 
                        <li>
                            <div class="row">
                                <div class="card">
                                    <div class="card-content">
                                    <h5 style="margin-bottom: 16px; margin-top: -6px;">BOBOT (W)</h5>
                                        <table class="responsive-table">
                                            <thead>
                                                <tr>
                                                    <th><center>Value Kriteria Harga</center></th>
                                                    <th><center>Value Kriteria Ram</center></th>
                                                    <th><center>Value Kriteria Memori</center></th>
                                                    <th><center>Value Kriteria Processor</center></th>
                                                    <th><center>Value Kriteria Kamera</center></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td><center><?php echo($W1);?></center></td>
                                                    <td><center><?php echo($W2);?></center></td>
                                                    <td><center><?php echo($W3);?></center></td>
                                                    <td><center><?php echo($W4);?></center></td>
                                                    <td><center><?php echo($W5);?></center></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </li>
                    </ul>

                    <center>
                        <h4 class="header" style="margin-left: 24px; margin-bottom: 0px; margin-top: 24px; color: #635c73;">Matriks ternormalisasi terbobot, Y:</h4>
                    </center>
                    <ul>
                        <li>
                            <div class="row">
                                <div class="card">
                                    <div class="card-content">
                                        <h5 style="margin-bottom: 16px; margin-top: -6px;">Matriks Normalisasi terBobot "Y"</h5>
                                        <table class="responsive-table">

                                            <thead style="border-top: 1px solid #d0d0d0;">
                                                <tr>
                                                    <th><center>Alternatif</center></th>
                                                    <th><center>C1 (Cost)</center></th>
                                                    <th><center>C2 (Benefit)</center></th>
                                                    <th><center>C3 (Benefit)</center></th>
                                                    <th><center>C4 (Benefit)</center></th>
                                                    <th><center>C5 (Benefit)</center></th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php
                                                $query=mysqli_query($selectdb,"SELECT * FROM data_hp");
                                                $no=1;
                                                while ($data_hp=mysqli_fetch_array($query)) {
                                                    
                                                    $NormalisasiBobot[$no-1]=array(
                                                        $MatrikNormalisasi[$no-1][0]*$W1,
                                                        $MatrikNormalisasi[$no-1][1]*$W2,
                                                        $MatrikNormalisasi[$no-1][2]*$W3,
                                                        $MatrikNormalisasi[$no-1][3]*$W4,
                                                        $MatrikNormalisasi[$no-1][4]*$W5 );

                                                        ?>
                                                        <tr>
                                                            <td><center><?php echo "A" . $no; ?></center></td>
                                                            <td><center><?php echo round($MatrikNormalisasi[$no-1][0]*$W1,6); ?></center></td>
                                                            <td><center><?php echo round($MatrikNormalisasi[$no-1][1]*$W2,6); ?></center></td>
                                                            <td><center><?php echo round($MatrikNormalisasi[$no-1][2]*$W3,6); ?></center></td>
                                                            <td><center><?php echo round($MatrikNormalisasi[$no-1][3]*$W4,6); ?></center></td>
                                                            <td><center><?php echo round($MatrikNormalisasi[$no-1][4]*$W5,6); ?></center></td>
                                                        </tr>
                                                        <?php
                                                        $no++;
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>

                        <center>
                            <h4 class="header" style="margin-left: 24px; margin-bottom: 0px; margin-top: 24px; color: #635c73;">Matrik Solusi ideal positif dan negatif
                            </h4>
                        </center>
                        <ul>
                            <li>
                                <div class="row">
                                    <div class="card">
                                        <div class="card-content">
                                            <h5 style="margin-bottom: 16px; margin-top: -6px;">Matrik Solusi ideal positif "A+" dan negatif "A-"
                                            </h5>
                                            <table class="responsive-table">

                                                <thead style="border-top: 1px solid #d0d0d0;">
                                                    <tr>
                                                        <th><center></center></th>
                                                        <th><center>Y1 (Cost)</center></th>
                                                        <th><center>Y2 (Benefit)</center></th>
                                                        <th><center>Y3 (Benefit)</center></th>
                                                        <th><center>Y4 (Benefit)</center></th>
                                                        <th><center>Y5 (Benefit)</center></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $NormalisasiBobotTrans = Transpose($NormalisasiBobot);
                                                    ?>
                                                    <tr>
                                                        <?php  
                                                        // LOGIC FIX: Karena rating angka di DB semakin mahal nilainya semakin kecil (Harga 11jt = 1), maka seluruh kriteria dihitung menggunakan max untuk solusi ideal positif (Y+)
                                                        $idealpositif=array(max($NormalisasiBobotTrans[0]),max($NormalisasiBobotTrans[1]),max($NormalisasiBobotTrans[2]),max($NormalisasiBobotTrans[3]),max($NormalisasiBobotTrans[4]));
                                                        ?>
                                                        <td><center><?php echo "Y+"; ?> </center></td>
                                                        <td><center><?php echo(round(max($NormalisasiBobotTrans[0]),6));?>&nbsp;(max)</center></td>
                                                        <td><center><?php echo(round(max($NormalisasiBobotTrans[1]),6));?>&nbsp;(max)</center></td>
                                                        <td><center><?php echo(round(max($NormalisasiBobotTrans[2]),6));?>&nbsp;(max)</center></td>
                                                        <td><center><?php echo(round(max($NormalisasiBobotTrans[3]),6));?>&nbsp;(max)</center></td>
                                                        <td><center><?php echo(round(max($NormalisasiBobotTrans[4]),6));?>&nbsp;(max)</center></td>
                                                    </tr>
                                                    <tr>
                                                        <?php  
                                                        // Sama halnya dengan negatif, kita menggunakan min() pada semua parameter
                                                        $idealnegatif=array(min($NormalisasiBobotTrans[0]),min($NormalisasiBobotTrans[1]),min($NormalisasiBobotTrans[2]),min($NormalisasiBobotTrans[3]),min($NormalisasiBobotTrans[4]));
                                                        ?>
                                                        <td><center><?php echo "Y-"; ?> </center></td>
                                                        <td><center><?php echo(round(min($NormalisasiBobotTrans[0]),6));?>&nbsp;(min)</center></td>
                                                        <td><center><?php echo(round(min($NormalisasiBobotTrans[1]),6));?>&nbsp;(min)</center></td>
                                                        <td><center><?php echo(round(min($NormalisasiBobotTrans[2]),6));?>&nbsp;(min)</center></td>
                                                        <td><center><?php echo(round(min($NormalisasiBobotTrans[3]),6));?>&nbsp;(min)</center></td>
                                                        <td><center><?php echo(round(min($NormalisasiBobotTrans[4]),6));?>&nbsp;(min)</center></td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>

                        <center>
                            <h4 class="header" style="margin-left: 24px; margin-bottom: 0px; margin-top: 24px; color: #635c73;">Jarak antara nilai terbobot setiap alternatif terhadap solusi ideal positif                                            
                            </h4>
                        </center>
                        <ul>
                            <li>
                                <div class="row">
                                    <div class="card" style="margin-left: 320px;margin-right: 320px;">
                                        <div class="card-content">
                                            <table class="responsive-table" >

                                                <thead style="border-top: 1px solid #d0d0d0;">
                                                    <tr>
                                                        <th><center>D+</center></th>
                                                        <th><center></center></th>
                                                        <th><center>D-</center></th>
                                                        <th><center></center></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $query=mysqli_query($selectdb,"SELECT * FROM data_hp");
                                                    $no=1;
                                                    $Dplus=JarakIplus($idealpositif,$NormalisasiBobot);
                                                    $Dmin=JarakIplus($idealnegatif,$NormalisasiBobot);
                                                    while ($data_hp=mysqli_fetch_array($query)) {

                                                        ?>
                                                        <tr>
                                                            <td><center><?php echo "D" . $no; ?></center></td>
                                                            <td><center><?php echo round($Dplus[$no-1],6); ?></center></td>
                                                            <td><center><?php echo "D" . $no; ?></center></td>
                                                            <td><center><?php echo round($Dmin[$no-1],6); ?></center></td>
                                                        </tr>
                                                        <?php
                                                        $no++;
                                                    }
                                                    ?>
                                                </tbody>
                                            </table>

                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>

                        <center>
                            <h4 class="header" style="margin-left: 24px; margin-bottom: 0px; margin-top: 24px; color: #635c73;">Nilai Preferensi untuk Setiap alternatif (V)                                               
                            </h4>
                        </center>
                        <ul>
                            <li>
                                <div class="row">
                                    <div class="card" style="margin-left: 320px;margin-right: 320px;">
                                        <div class="card-content">
                                            <table class="responsive-table" >

                                                <thead style="border-top: 1px solid #d0d0d0;">
                                                    <tr>
                                                        <th><center>Nilai Preferensi "V"</center></th>
                                                        <th><center>Nilai</center></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $query=mysqli_query($selectdb,"SELECT * FROM data_hp");
                                                    $no=1;
                                                    $nilaiV = array();
                                                    while ($data_hp=mysqli_fetch_array($query)) {
                                                        
                                                        // Cegah division by zero error
                                                        $pembagi_preferensi = ($Dmin[$no-1]+$Dplus[$no-1]);
                                                        $hasil_V = ($pembagi_preferensi != 0) ? $Dmin[$no-1]/$pembagi_preferensi : 0;
                                                        
                                                        array_push($nilaiV, $hasil_V);
                                                        ?>
                                                        <tr>
                                                            <td><center><?php echo "V" . $no; ?></center></td>
                                                            <td><center><?php echo $hasil_V; ?></center></td>
                                                        </tr>
                                                        <?php
                                                        $no++;
                                                    }

                                                    ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>

                        <center>
                            <h4 class="header" style="margin-left: 24px; margin-bottom: 0px; margin-top: 24px; color: #635c73;">Nilai Preferensi tertinggi
                            </h4>
                        </center>
                        <ul>
                            <li>
                                <div class="row">
                                    <div class="card" style="margin-left: 300px;margin-right: 300px;">
                                        <div class="card-content">
                                            <table class="responsive-table" >

                                                <thead style="border-top: 1px solid #d0d0d0;">
                                                    <tr>
                                                        <th><center>Kode</center></th>
                                                        <th><center>Nilai Preferensi Tertinggi</center></th>
                                                        <th><center>Alternatif HP Terpilih</center></th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $testmax = max($nilaiV);
                                                    for ($i=0; $i < count($nilaiV); $i++) { 
                                                        // Menggunakan pembulatan 6 desimal agar tidak error akibat selisih kecil floating point
                                                        if (round($nilaiV[$i], 6) == round($testmax, 6)) {
                                                            ?>
                                                            <tr>
                                                                <td><center><?php echo "V".($i+1); ?></center></td>
                                                                <td><center><?php echo $nilaiV[$i]; ?></center></td>
                                                                <!-- BUG FIX: Menggunakan Array Data HP agar terhindar dari Error Missing ID di Database -->
                                                                <td><center><b><?php echo $array_nama_hp[$i]; ?></b></center></td>
                                                            </tr>
                                                            <?php
                                                        }
                                                    } ?>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    <div class="row center">
                        <a href="rekomendasi.php" id="download-button" class="waves-effect waves-light btn" style="margin-top: 0px">Hitung Rekomendasi Ulang</a>
                    </div>
                </div>
            </div>
        </div>

        <div id="about" class="modal">
            <div class="modal-content">
                <h4 style="color:#4e73df;">Tentang</h4>
                <p>
Aplikasi <b>Sistem Pendukung Keputusan Pemilihan Smartphone</b> ini dikembangkan sebagai bagian dari 
tugas <b>Ujian Akhir Semester (UAS)</b> pada mata kuliah <b>Sistem Pendukung Keputusan</b>.

<br><br>

Sistem ini dirancang untuk membantu pengguna dalam menentukan pilihan smartphone terbaik 
berdasarkan beberapa kriteria penting, dengan menggunakan metode <b>TOPSIS (Technique for Order Preference by Similarity to Ideal Solution)</b>. 
Metode ini mampu memberikan rekomendasi yang objektif, terukur, dan mudah dipahami.

<br><br>

Pengembangan aplikasi ini dilakukan oleh:
<br>
1. <b>Reza Maulana</b><br>
2. <b>Muhammad Faisal Akbar</b>

<br><br>

Diharapkan aplikasi ini dapat menjadi solusi sederhana namun efektif dalam mendukung proses pengambilan keputusan, 
khususnya dalam memilih smartphone yang sesuai dengan kebutuhan pengguna.
</p>
            </div>
            <div class="modal-footer">
                <a href="#!" class="modal-action modal-close waves-effect waves-green btn-flat">Tutup</a>
            </div>
        </div>

        <div class="footer-copyright" style="padding: 0px 0px; background-color: white">
            <div class="container">
                <p align="center" style="color: #999">&copy; 2026 Sistem Pendukung Keputusan Pemilihan Smartphone.</p>
            </div>
        </div>

        <script type="text/javascript">
            $(document).ready(function(){
                $('.parallax').parallax();
                $('.modal').modal();
            });
        </script>
    </body>
    </html>