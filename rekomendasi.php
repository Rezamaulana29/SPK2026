<!DOCTYPE html>
<html>
<head>
	<title>Sistem Pendukung Keputusan Pemilihan Smartphone</title>
	<!--Import Google Icon Font-->
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
	<!--Import materialize.css-->
	<link type="text/css" rel="stylesheet" href="assets/css/materialize.css"  media="screen,projection"/>
	<link rel="stylesheet" href="assets/css/table.css">
	<link rel="stylesheet" href="assets/css/style.css">

	<link rel="apple-touch-icon" sizes="76x76" href="assets/image/apple-icon.png"> 	<link rel="icon" type="image/png" sizes="96x96" href="assets/image/favicon.png">

	<!--Let browser know website is optimized for mobile-->
	<meta name="viewport" content="width=device-width, initial-scale=1.0"/>
	<!--Import jQuery before materialize.js-->
	<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
	<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
	<script type="text/javascript" src="assets/js/materialize.js"></script>
	
	<!-- Font Awesome -->
	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.5.0/css/font-awesome.min.css">
</head>
<body>
	<div class="navbar-fixed">
	<nav>
    	<div class="container">
					
						<div class="nav-wrapper">

								<ul class="left" style="margin-left: -52px;">
									<li><a href="index.php">HOME</a></li>
									<li><a class="active" href="rekomendasi.php">REKOMENDASI</a></li>
                                    <li><a href="daftar_hp.php">DAFTAR SMARTPHONE</a></li>
                                    <li><a href="#about">TENTANG</a></li>
								</ul>
						</div>
					
        </div>
		</nav>
		</div>
		<!-- Body Start -->

		<!-- Daftar Laptop Start -->
        <div style="background-color: #efefef">
            <div class="container">
                <div class="section-card" style="padding: 32px 0px 20px 0px">
                    <ul>
                        <li>
                            <div class="row">
                                <div class="col s3">
                                </div>
                                <div class="col s6">      
                                    <div class="card">
                                        <div class="card-content">
                                            <div class="row">
                                                <center><h4>Masukan Bobot</h4></center>
                                                <br>
                                                <form class = "col s12" method="POST" action="hasil.php">
                                                    <div class = "row">
                                                        <div class="col s12">

                                                            <div class="col s6" style="margin-top: 10px;">
                                                                <b>Kriteria Harga</b>
                                                            </div>
                                                            <div class="col s6">
                                                                <select required name="harga">
                                                                    <option value = "" disabled selected style="color: #eceff1;">Kriteria Harga</option>
                                                                    <option value = "6">< Rp. 1.000.000</option>
                                                                    <option value = "5">1.000.000 - 3.000.000</option>
                                                                    <option value = "4">3.000.000 - 4.000.000</option>
                                                                    <option value = "3">4.000.000 - 5.000.000</option>
                                                                    <option value = "2"> 5.000.000 - 7.000.000 </option>
                                                                    <option value = "1">> Rp. 10.000.000</option>
                                                                </select>
                                                            </div>

                                                            <div class="col s6" style="margin-top: 10px;">
                                                            <b>RAM</b>
                                                            </div>
                                                            <div class="col s6">
                                                                <select required name="ram">
                                                                    <option value = "" disabled selected>Kriteria RAM</option> 
                                                                    <option value = "1">0 - 1 Gb</option>
                                                                    <option value = "2">2 Gb</option>
                                                                    <option value = "3">3 Gb</option>
                                                                    <option value = "4">4 Gb</option>
                                                                    <option value = "5">5 Gb</option>
                                                                    <option value = "5">8-12 GB</option>
                                                                    <option value = "5">16 GB</option>
                                                                </select>
                                                            </div>

                                                            <div class="col s6" style="margin-top: 10px;">
                                                                <b>Memori</b>
                                                            </div>
                                                            <div class="col s6">
                                                                <select required name="memori">
                                                                    <option value = "" disabled selected>Kriteria Penyimpanan</option>
                                                                    <option value = "1">4 Gb</option>
                                                                    <option value = "2">8 Gb</option>
                                                                    <option value = "3">16 Gb</option>
                                                                    <option value = "4">32 Gb</option>
                                                                    <option value = "4">128 GB</option>
                                                                    <option value = "5">256 GB</option>
                                                                    <option value = "5">512 GB</option>
                                                                </select>
                                                            </div>

                                                            <div class="col s6" style="margin-top: 10px;">
                                                                <b>Processor</b>
                                                            </div>
                                                            <div class="col s6">
                                                                <select required name="processor">
                                                                    <option value = "" disabled selected>Kriteria Processor</option>
                                                                    <option value = "1">Dualcore</option>
                                                                    <option value = "3">Quadcore</option>
                                                                    <option value = "5">Octacore</option>
                                                                    <option value = "4">Hexacore</option>
                                                                </select>
                                                            </div>

                                                            <div class="col s6" style="margin-top: 10px;">
                                                                <b>Kamera</b>
                                                            </div>
                                                            <div class="col s6">
                                                                <select required name="kamera">
                                                                    <option value = "" disabled selected>Kriteria Kamera</option>
                                                                    <option value="1">5 MP</option>
                                                                    <option value="2">8 MP</option>
                                                                    <option value="3">12 MP</option>
                                                                    <option value="3">13 MP</option>
                                                                    <option value="4">24 MP</option>
                                                                    <option value="4">50 MP</option>
                                                                    <option value="5">64 MP</option>
                                                                    <option value="5">108 MP</option>
                                                                </select>
                                                            </div>
                                                            
                                                        </div>  
                                                    <center><button type="submit" class="waves-effect waves-light btn" style="margin-bottom:-46px;">Hitung</button></center>	
                                                </form>       
                                            </div>
                                        </div>
                                    </div>                    
                                </div>
                                <div class="col s3">
                                </div>
                            </div>
                        </li>
                    </ul>	     
                </div>
            </div>
        </div>
        <!-- Rekomendasi Laptop End -->

    <!-- Modal Start -->
	<div id="about" class="modal">
        <div class="modal-content">
          <h4 style="color:#4e73df;">Tentang</h4>
          <p>
Aplikasi Sistem Pendukung Keputusan Pemilihan Smartphone ini dikembangkan sebagai bagian dari 
tugas Ujian Akhir Semester (UAS) pada mata kuliah Sistem Pendukung Keputusan.

<br><br>

Sistem ini dirancang untuk membantu pengguna dalam menentukan pilihan smartphone terbaik 
berdasarkan beberapa kriteria penting, dengan menggunakan metode TOPSIS (Technique for Order Preference by Similarity to Ideal Solution). 
Metode ini mampu memberikan rekomendasi yang objektif, terukur, dan mudah dipahami.

<br><br>

Pengembangan aplikasi ini dilakukan oleh:
<br>
1. Reza Maulana<br>
2. Muhammad Faisal Akbar

<br><br>

Diharapkan aplikasi ini dapat menjadi solusi sederhana namun efektif dalam mendukung proses pengambilan keputusan, 
khususnya dalam memilih smartphone yang sesuai dengan kebutuhan pengguna.
</p>
        </div>
        <div class="modal-footer">
          <a href="#!" class="modal-action modal-close waves-effect waves-green btn-flat">Tutup</a>
        </div>
    </div>
    <!-- Modal End -->

    <!-- Body End -->

    <!-- Footer Start -->
	<div class="footer-copyright" style="padding: 0px 0px; background-color: white">
      <div class="container">
        <p align="center" style="color: #999">&copy; 2026 Sistem Pendukung Keputusan Pemilihan Smartphone.</p>
      </div>
    </div>
    <!-- Footer End -->
    <script type="text/javascript">
	  $(document).ready(function(){
	      $('.parallax').parallax();
          $('select').material_select();
          $('.modal').modal();
	    });
    </script>
</body>
</html>