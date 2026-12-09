<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Website Jurusan PPLG</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

html {
    scroll-behavior: smooth;
}

body {
    font-family: Arial, sans-serif;
    background: #202020;
    color: white;
}

.container {
    width: 100%;
    max-width: 525px;
    margin: 25px auto;
    background: white;
    overflow: hidden;
}

/* HEADER */
header {
    height: 75px;
    background: #eeeeee;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 22px;
}

.logo {
    font-size: 55px;
    font-weight: bold;
    color: #249e9b;
}

.header-icons {
    display: flex;
    align-items: center;
    gap: 25px;
}

.header-icons svg {
    width: 34px;
    height: 34px;
    fill: none;
    stroke: #111111;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

/* SAMBUTAN */
.welcome {
    margin-top: 30px;
    height: 195px;
    background: #6199a8;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 20px;
}

.welcome h2 {
    font-size: 22px;
    font-weight: normal;
    line-height: 2.5;
}

.laptop {
    font-size: 70px;
    margin-right: 35px;
}

/* NAVBAR */
nav {
    height: 155px;
    background: white;
    display: flex;
    align-items: flex-start;
    justify-content: space-around;
    padding-top: 25px;
}

nav a {
    width: 100px;
    height: 55px;
    border-radius: 40px;
    background: #d1eee6;
    color: #111111;
    text-decoration: none;
    display: flex;
    justify-content: center;
    align-items: center;
}

nav a svg {
    width: 27px;
    height: 27px;
    fill: none;
    stroke: #111111;
    stroke-width: 2;
    stroke-linecap: round;
    stroke-linejoin: round;
}

/* KONTEN */
section {
    background: #6199a8;
    color: #eeeeee;
    margin-bottom: 25px;
    padding: 10px 5px 25px;
}

/* JUDUL */
.judul {
    background: #315b73;
    border-radius: 30px;
    text-align: center;
    font-size: 23px;
    font-weight: normal;
    padding: 8px;
    margin: 0 25px 12px;
}

/* TENTANG JURUSAN */
.tentang p {
    font-size: 21px;
    line-height: 1.5;
}

/* DATA GURU */
table {
    width: 100%;
    border-collapse: collapse;
    table-layout: fixed;
    font-size: 20px;
}

th, td {
    text-align: left;
    font-weight: normal;
    padding: 5px 2px;
}

th:nth-child(1),
td:nth-child(1) {
    width: 15%;
}

th:nth-child(2),
td:nth-child(2) {
    width: 24%;
}

th:nth-child(3),
td:nth-child(3) {
    width: 22%;
}

th:nth-child(4),
td:nth-child(4) {
    width: 39%;
}

/* ABOUT */
.about {
    padding-bottom: 25px;
}

.about h3 {
    font-size: 21px;
    font-weight: normal;
    margin: 25px 25px 5px;
}

.about p {
    font-size: 21px;
    line-height: 1.5;
    padding: 0 25px 0 55px;
}

/* FOOTER */
footer {
    background: #d1eee6;
    color: #222222;
    text-align: center;
    padding: 14px;
    font-size: 21px;
}

/* RESPONSIVE HP */
@media (max-width: 525px) {
    .container {
        margin: 0 auto;
    }

    .welcome h2 {
        font-size: 19px;
    }

    .laptop {
        font-size: 55px;
        margin-right: 5px;
    }

    .judul {
        font-size: 20px;
    }

    .tentang p,
    .about p {
        font-size: 18px;
    }

    table {
        font-size: 16px;
    }

    nav a {
        width: 80px;
    }
}
</style>
</head>

<body>

<div class="container">

    <!-- HEADER -->
    <header>
        <div class="logo">P.</div>

        <div class="header-icons">

            <!-- SEARCH -->
            <svg viewBox="0 0 24 24">
                <circle cx="10.5" cy="10.5" r="7.5"/>
                <path d="M16 16L22 22"/>
            </svg>

            <!-- NOTIFICATION -->
            <svg viewBox="0 0 24 24">
                <path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/>
                <path d="M10 21h4"/>
            </svg>

            <!-- DOWNLOAD -->
            <svg viewBox="0 0 24 24">
                <path d="M12 3v18M5 14l7 7 7-7"/>
            </svg>

        </div>
    </header>

    <!-- SELAMAT DATANG -->
    <div class="welcome" id="home">

        <h2>
            Selamat Datang di<br>
            PPLG<br>
            SMKN 4 Tasikmalaya
        </h2>

        <div class="laptop">💻</div>

    </div>

    <!-- NAVBAR -->
    <nav>

        <!-- HOME -->
        <a href="#home">
            <svg viewBox="0 0 24 24">
                <path d="M3 10.5L12 3l9 7.5"/>
                <path d="M5.5 9.5V21h13V9.5"/>
                <path d="M9 21v-7h6v7"/>
            </svg>
        </a>

        <!-- USER -->
        <a href="#guru">
            <svg viewBox="0 0 24 24">
                <circle cx="12" cy="7" r="3"/>
                <path d="M4 20c0-5 3-7 8-7s8 2 8 7z"/>
            </svg>
        </a>

        <!-- ABOUT -->
        <a href="#about">
            <svg viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 11v6"/>
                <circle cx="12" cy="7.5" r="0.7"
                fill="currentColor"/>
            </svg>
        </a>

    </nav>

    <!-- TENTANG JURUSAN -->
    <section class="tentang">

        <h2 class="judul">
            Tentang jurusan pplg
        </h2>

        <p>
            PPLG bukan sekedar mengetik di keyboard,
            ini tentang seni membangun dunia melalui
            perangkat lunak dan gim
        </p>

    </section>

    <!-- DATA GURU -->
    <section id="guru">

        <h2 class="judul">
            Data Guru
        </h2>

        <table>
            <tr>
                <th>No</th>
                <th>N. Guru</th>
                <th>M. pel</th>
                <th>Kontak</th>
            </tr>

            <tr>
                <td>1</td>
                <td>aisah</td>
                <td>mtk</td>
                <td>6473765554</td>
            </tr>

            <tr>
                <td>2</td>
                <td>siti</td>
                <td>ipa</td>
                <td>6363728222</td>
            </tr>

            <tr>
                <td>3</td>
                <td>agus</td>
                <td>sunda</td>
                <td>376387672</td>
            </tr>
        </table>

    </section>

    <!-- ABOUT -->
    <section class="about" id="about">

        <h2 class="judul">
            About
        </h2>

        <h3>Visi</h3>

        <p>
            berfokus pada keahlian teknologi,
            kemandirian, inovasi, dan kesiapan
            kerja di industri digital
        </p>

        <h3>Misi</h3>

        <p>
            Meyelenggarakan pembelajaran
            berbasis industri (Project-Based
            Learning) untuk menguasai bahasa
            pemrograman terkini
        </p>

    </section>

    <!-- FOOTER -->
    <footer>
        Tahun ajaran 2025/2026
    </footer>

</div>

</body>
</html>