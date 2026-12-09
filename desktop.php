<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Website PPLG SMKN 4 Tasikmalaya</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #eeeeee;
            color: #222;
        }

        .container {
            display: flex;
            min-height: 100vh;
            max-width: 1200px;
            margin: auto;
            background: white;
        }

        /* SIDEBAR */
        .sidebar {
            width: 220px;
            background: #c9f0f5;
            padding: 25px 15px;
            flex-shrink: 0;
        }

        .logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .logo h1 {
            font-size: 55px;
            color: #008b91;
        }

        .logo h3 {
            font-size: 18px;
        }

        .logo p {
            font-size: 10px;
        }

        .menu a {
            display: block;
            padding: 12px;
            margin-bottom: 10px;
            text-decoration: none;
            color: #222;
            border-radius: 25px;
            font-size: 14px;
        }

        .menu a:hover,
        .menu a.active {
            background: #54c5bd;
        }

        /* KONTEN */
        .main {
            flex: 1;
            padding: 20px;
            min-width: 0;
        }

        /* HEADER */
        .header {
            background: #eeeeee;
            padding: 13px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .header input {
            border: none;
            background: transparent;
            outline: none;
            font-size: 15px;
            width: 80%;
        }

        /* DASHBOARD */
        .welcome {
            background: linear-gradient(90deg, #087d8c, #079eaa);
            color: white;
            padding: 25px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 3px;
        }

        .welcome h2 {
            font-size: 22px;
            margin: 10px 0;
        }

        .welcome p {
            font-size: 17px;
        }

        .welcome .laptop {
            font-size: 55px;
        }

        .statistics {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
        }

        .stat-box {
            flex: 1;
            background: #d5f3f6;
            padding: 20px;
            text-align: center;
            display: flex;
            justify-content: space-around;
            align-items: center;
        }

        .stat-box h2 {
            font-size: 28px;
            color: #087d8c;
        }

        .about-short {
            background: #0796a1;
            color: white;
            padding: 20px;
            margin-bottom: 30px;
            text-align: center;
        }

        .about-short h3 {
            margin-bottom: 20px;
            font-weight: normal;
        }

        .about-short p {
            font-size: 17px;
            text-align: left;
        }

        /* JUDUL SECTION */
        .section {
            margin-bottom: 30px;
            border-top: 12px solid #07999e;
        }

        .section-title {
            background: #d3f1f5;
            text-align: center;
            padding: 13px;
            font-size: 22px;
        }

        /* DATA GURU */
        .teacher-content {
            background: #0796a1;
            padding: 25px;
            color: white;
        }

        .search {
            background: #eeeeee;
            color: #222;
            padding: 10px;
            border-radius: 25px;
            width: 230px;
            margin-bottom: 35px;
        }

        .search input {
            border: none;
            outline: none;
            background: transparent;
            width: 80%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 17px 8px;
            text-align: center;
        }

        th {
            font-size: 17px;
        }

        td {
            font-size: 16px;
        }

        /* ABOUT */
        .about-content {
            background: #0796a1;
            color: white;
            padding: 20px;
        }

        .about-content h3 {
            margin: 10px 0 25px;
            font-size: 23px;
        }

        .about-content p {
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .about-content h2 {
            margin-bottom: 15px;
            font-size: 21px;
        }

        .about-content .visi {
            font-size: 22px;
            padding: 0 20px;
        }

        .about-content .misi {
            font-size: 20px;
            padding: 0 20px;
        }

        /* FOOTER */
        footer {
            background: #eeeeee;
            text-align: center;
            padding: 12px;
            font-size: 18px;
        }

        /* RESPONSIVE */
        @media (max-width: 650px) {
            .sidebar {
                width: 110px;
                padding: 15px 8px;
            }

            .logo h1 {
                font-size: 35px;
            }

            .logo h3 {
                font-size: 13px;
            }

            .menu a {
                font-size: 11px;
                padding: 10px 5px;
                text-align: center;
            }

            .main {
                padding: 10px;
            }

            .welcome {
                padding: 15px;
            }

            .welcome h2 {
                font-size: 17px;
            }

            .statistics {
                gap: 8px;
            }

            .stat-box {
                padding: 10px 5px;
                flex-direction: column;
                gap: 8px;
            }

            .stat-box h2 {
                font-size: 20px;
            }

            .teacher-content {
                padding: 10px 5px;
                overflow-x: auto;
            }

            table {
                min-width: 400px;
            }

            th, td {
                padding: 12px 5px;
                font-size: 13px;
            }

            .about-content .visi,
            .about-content .misi {
                font-size: 16px;
                padding: 0 5px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            <h1>PPLG</h1>
            <h3>PPLG</h3>
            <p>SMKN 4 TASIKMALAYA</p>
        </div>

        <nav class="menu">
            <a href="#dashboard" class="active">⌂ Dashboard</a>
            <a href="#guru">♙ Data Guru</a>
            <a href="#about">ⓘ About</a>
        </nav>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- HEADER -->
        <div class="header">
            🔍 <input type="text" placeholder="Cari di sini...">
            <span style="float:right;">♧　♙　↓</span>
        </div>

        <!-- DASHBOARD -->
        <section id="dashboard">

            <div class="welcome">
                <div>
                    <p>Selamat Datang di</p>
                    <h2>PPLG</h2>
                    <p>SMKN 4 Tasikmalaya</p>
                </div>

                <div class="laptop">💻</div>
            </div>

            <div class="statistics">

                <div class="stat-box">
                    <span style="font-size:35px;">♙</span>
                    <div>
                        <h3>Total Guru</h3>
                        <h2>39</h2>
                    </div>
                </div>

                <div class="stat-box">
                    <span style="font-size:35px;">⌂</span>
                    <div>
                        <h3>Total Kelas</h3>
                        <h2>10</h2>
                    </div>
                </div>

            </div>

            <div class="about-short">
                <h3>Tentang jurusan PPLG</h3>
                <p>
                    PPLG bukan sekadar tentang mengetik di
                    keyboard, ini tentang seni membangun dunia
                    baru melalui perangkat lunak dan gim.
                </p>
            </div>

        </section>

        <!-- DATA GURU -->
        <section id="guru" class="section">

            <h2 class="section-title">Data Guru</h2>

            <div class="teacher-content">

                <div class="search">
                    🔍
                    <input
                        type="text"
                        id="cariGuru"
                        placeholder="Cari nama guru..."
                        onkeyup="searchGuru()">
                </div>

                <table id="tabelGuru">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Guru</th>
                            <th>Mata Pelajaran</th>
                            <th>Kontak</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>Aisah</td>
                            <td>Matematika</td>
                            <td>123765</td>
                        </tr>

                        <tr>
                            <td>2</td>
                            <td>Siti</td>
                            <td>IPA</td>
                            <td>789732</td>
                        </tr>

                        <tr>
                            <td>3</td>
                            <td>Agus</td>
                            <td>Sunda</td>
                            <td>678099</td>
                        </tr>
                    </tbody>

                </table>

            </div>

        </section>

        <!-- ABOUT -->
        <section id="about" class="section">

            <h2 class="section-title">About</h2>

            <div class="about-content">

                <h3>Tentang jurusan PPLG</h3>

                <center>
                    <h3>Profil jurusan</h3>
                </center>

                <p>
                    Di Jurusan PPLG, setiap baris kode yang ditulis
                    adalah langkah nyata menuju inovasi tanpa batas.
                    Kami melatih logika untuk menciptakan solusi,
                    mengasah kreativitas untuk membangun dunia
                    digital yang lebih interaktif, dan membentuk
                    karakter yang disiplin serta kompeten di bidang
                    teknologi.
                </p>

                <h2>Visi</h2>

                <p class="visi">
                    berfokus pada keahlian teknologi, kemandirian,
                    inovasi, dan kesiapan kerja di industri digital
                </p>

                <h2>Misi</h2>

                <p class="misi">
                    <b>Menyelenggarakan</b> pembelajaran berbasis
                    industri (<i>Project-Based Learning</i>) untuk
                    menguasai bahasa pemrograman terkini.
                </p>

            </div>

        </section>

        <!-- FOOTER -->
        <footer>
            Tahun Ajaran 2025/2026
        </footer>

    </main>

</div>

<script>
    function searchGuru() {
        let input = document.getElementById("cariGuru");
        let filter = input.value.toLowerCase();

        let tabel = document.getElementById("tabelGuru");
        let baris = tabel.getElementsByTagName("tr");

        for (let i = 1; i < baris.length; i++) {
            let nama = baris[i].getElementsByTagName("td")[1];

            if (nama) {
                let teks = nama.textContent.toLowerCase();

                if (teks.includes(filter)) {
                    baris[i].style.display = "";
                } else {
                    baris[i].style.display = "none";
                }
            }
        }
    }
</script>

</body>
</html>