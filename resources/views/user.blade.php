<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Portofolio</title>

<style>
html {
    scroll-behavior: smooth;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: #cfc5c5;
}

/* NAVBAR */
.navbar {
    background: #7c6a6a;
    color: white;
    padding: 15px 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.navbar a {
    color: white;
    text-decoration: none;
    margin: 0 10px;
}

/* HERO */
.hero {
    display: flex;
    align-items: center;
    padding: 50px;
    background: #ddd;
}

.profile {
    width: 180px;
    height: 180px;
    background: #bbb;
    border-radius: 50%;
    margin-right: 40px;
}

/* TAMBAHAN FOTO */
.profile img {
    width: 100%;
    height: 100%;
    border-radius: 50%;
    object-fit: cover;
}

/* SECTION */
.section {
    padding: 40px;
    background: #a99595;
    color: white;
}

.container {
    display: flex;
    gap: 30px;
}

/* CARD */
.card {
    background: #ddd;
    color: black;
    padding: 20px;
    border-radius: 12px;
    flex: 1;
}

/* SKILLS */
.bar {
    background: #bbb;
    border-radius: 10px;
    margin: 10px 0;
}

.bar-fill {
    height: 10px;
    background: #7c6a6a;
    border-radius: 10px;
}

/* CONTACT */
input, textarea {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border-radius: 8px;
    border: none;
}

/* PROJECT */
.project-container {
    display: flex;
    justify-content: center;
    gap: 30px;
    margin-top: 20px;
}

.project-box {
    width: 220px;
    height: 250px;
    background: #eee;
    border-radius: 12px;
}

.project-box:hover {
    transform: scale(1.05);
    transition: 0.3s;
}

/* FOOTER */
.footer {
    background: #5f4f4f;
    color: white;
    text-align: center;
    padding: 12px;
}
</style>
</head>

<body>

<!-- NAVBAR -->
<div class="navbar">
    <b>Portofolio</b>
    <div>
        <a href="#beranda">Beranda</a>
        <a href="#about">About me</a>
        <a href="#about">Skills</a>
        <a href="#experience">Experience</a>
        <a href="#contact">Contact</a>
        <a href="#project">Project</a>
    </div>
</div>

<!-- HERO -->
<div class="hero" id="beranda">
    <div class="profile">
        <img src="foto.jpg">
    </div>
    <div>
        <h3>Selamat datang di portofolio saya!</h3>
        <p>
            Saya Bunga arum dani, siswi jurusan PPLG yang tertarik pada UI/UX Design 
            dan pengembangan website. Saya suka membuat tampilan yang sederhana, 
            menarik, dan mudah digunakan.
        </p>
    </div>
</div>

<!-- ABOUT + SKILLS -->
<div class="section" id="about">
    <div class="container">

        <div class="card">
            <h3>About me</h3>
            <p>
                Halo! Saya bunga arum dani, siswi jurusan PPLG yang memiliki minat 
                di bidang teknologi khususnya UI/UX dan pembuatan website.
            </p>
        </div>

        <div class="card">
            <h3>Skills</h3>

            HTML
            <div class="bar"><div class="bar-fill" style="width:80%"></div></div>

            CSS
            <div class="bar"><div class="bar-fill" style="width:70%"></div></div>

            JavaScript
            <div class="bar"><div class="bar-fill" style="width:60%"></div></div>

            Python
            <div class="bar"><div class="bar-fill" style="width:75%"></div></div>
        </div>

    </div>
</div>

<!-- EXPERIENCE + CONTACT -->
<div class="section" id="experience">
    <div class="container">

        <div class="card">
            <h3>Experience</h3>
            <p><b>Projek Website Sekolah</b> (2024)</p>
            <p>Membuat website sederhana menggunakan HTML dan CSS.</p>

            <p><b>Belajar UI/UX Design</b> (2025 - Sekarang)</p>
            <p>Belajar menggunakan Figma dan membuat beberapa desain tampilan aplikasi.</p>
        </div>

        <div class="card" id="contact">
            <h3>Contact</h3>

            @if(session('success'))
                <p style="color:green;">{{ session('success') }}</p>
            @endif

            <form method="POST" action="/contact">
                @csrf
                <input type="text" name="nama" placeholder="Nama" required>
                <input type="email" name="email" placeholder="Email" required>
                <textarea name="pesan" placeholder="Pesan" required></textarea>
                <button type="submit">Kirim</button>
            </form>
        </div>

    </div>
</div>

<!-- PROJECT -->
<div class="section" id="project">
    <h3>Project</h3>
    <div class="project-container">
        <div class="project-box"></div>
        <div class="project-box"></div>
        <div class="project-box"></div>
    </div>
</div>

<!-- FOOTER -->
<div class="footer">
    All rights reserved © 2024-2027 Bunga arum dani
</div>

</body>
</html>