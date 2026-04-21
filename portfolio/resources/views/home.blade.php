<!DOCTYPE html>
<html>
<head>
    <title>Portfolio Raffi</title>

    <!-- BOOTSTRAP -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- BOOTSTRAP ICONS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <!-- AOS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <!-- EMAILJS -->
    <script src="https://cdn.jsdelivr.net/npm/@emailjs/browser@4/dist/email.min.js"></script>

    <style>
        html { scroll-behavior: smooth; }

        body {
            background: #0f0f0f;
            color: white;
        }

        .navbar {
            position: fixed;
            width: 100%;
            z-index: 999;
        }

        .hero {
            height: 100vh;
            background: url('/images/logo3.png') no-repeat center center/cover;
            display: flex;
            align-items: center;
            position: relative;
        }

        .overlay {
            position: absolute;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.7);
        }

        .hero-content {
            position: relative;
            z-index: 2;
            margin-left: 80px;
        }

        .hero-content h1 {
            color: orange;
            font-size: 50px;
            font-weight: bold;
        }

        section { padding: 90px 0; }

        .section-title {
            text-align: center;
            margin-bottom: 40px;
            color: orange;
            font-weight: bold;
        }

        .btn-orange {
            background: orange;
            color: black;
            font-weight: bold;
        }

        .btn-orange:hover {
            background: #ff9800;
        }

        .timeline {
            position: relative;
            max-width: 900px;
            margin: auto;
        }

        .timeline::after {
            content: '';
            position: absolute;
            width: 3px;
            background: orange;
            top: 0;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
        }

        .timeline-item {
            width: 50%;
            padding: 20px 40px;
            position: relative;
        }

        .timeline-item::after {
            content: '';
            position: absolute;
            width: 12px;
            height: 12px;
            background: orange;
            border-radius: 50%;
            top: 25px;
        }

        .left { left: 0; text-align: right; }
        .left::after { right: -6px; }

        .right { left: 50%; }
        .right::after { left: -6px; }

        .timeline-content {
            background: #1c1c1c;
            padding: 15px;
            border-radius: 10px;
        }

        footer a:hover {
            color: orange !important;
            transform: scale(1.2);
        }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand">RAFFI</a>

        <ul class="navbar-nav ms-auto flex-row gap-3">
            <li><a class="nav-link" href="#home">Home</a></li>
            <li><a class="nav-link" href="#about">About</a></li>
            <li><a class="nav-link" href="#skills">Skills</a></li>
            <li><a class="nav-link" href="#experience">Experience</a></li>
            <li><a class="nav-link" href="#projects">Project</a></li>
            <li><a class="nav-link" href="#contact">Contact</a></li>
        </ul>
    </div>
</nav>

<!-- HERO -->
<section id="home" class="hero">
    <div class="overlay"></div>

    <div class="hero-content" data-aos="fade-up">
        <h1>Halo, Saya Raffi</h1>
        <p>IT Support & Web Developer</p>

        <a href="#contact" class="btn btn-orange me-2">Hubungi Saya</a>
        <a href="cv/CV-M Raffi Ahmad Muttaqin.pdf" class="btn btn-orange">Download CV</a>
    </div>
</section>

<!-- ABOUT -->
<section id="about">
    <div class="container">
        <h2 class="section-title" data-aos="fade-down">About Me</h2>
        <p class="text-center" data-aos="fade-up">
            IT Support & Web Developer fokus networking, troubleshooting, dan web development.
        </p>
    </div>
</section>

<!-- SKILLS -->
<section id="skills" class="bg-dark">
    <div class="container">
        <h2 class="section-title" data-aos="fade-down">Skills</h2>

        <div class="row text-center">
            <div class="col-md-3" data-aos="zoom-in">Networking</div>
            <div class="col-md-3" data-aos="zoom-in" data-aos-delay="100">Laravel</div>
            <div class="col-md-3" data-aos="zoom-in" data-aos-delay="200">PHP</div>
            <div class="col-md-3" data-aos="zoom-in" data-aos-delay="300">Troubleshooting</div>
        </div>
    </div>
</section>

<!-- EXPERIENCE -->
<section id="experience">
    <div class="container">
        <h2 class="section-title" data-aos="fade-down">Experience</h2>

        <div class="timeline">

            <div class="timeline-item left" data-aos="fade-right">
                <div class="timeline-content">IT Support Internship - 2025</div>
            </div>

            <div class="timeline-item right" data-aos="fade-left">
                <div class="timeline-content">Network Lab - MikroTik & Cisco</div>
            </div>

            <div class="timeline-item left" data-aos="fade-right">
                <div class="timeline-content">Web Development - Laravel</div>
            </div>

        </div>
    </div>
</section>

<!-- PROJECTS -->
<section id="projects">
    <div class="container">
        <h2 class="section-title" data-aos="fade-down">Projects</h2>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up">
                <div class="card bg-dark p-3">Portfolio Website</div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                <div class="card bg-dark p-3">Network Setup</div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                <div class="card bg-dark p-3">Penguasa Lautan Game</div>
            </div>
        </div>
    </div>
</section>

<!-- CONTACT (FIXED KIRI KANAN) -->
<section id="contact" class="bg-dark">
    <div class="container">

        <h2 class="section-title" data-aos="fade-down">Contact</h2>

        <div class="row g-4">

            <!-- LEFT FORM -->
            <div class="col-md-6" data-aos="fade-right">

                <div class="p-4 bg-black rounded-3">

                    <h5 class="text-warning mb-3">Kirim Pesan</h5>

                    <form id="contact-form">

                        <input id="name" class="form-control mb-3" placeholder="Nama">
                        <input id="email" class="form-control mb-3" placeholder="Email">
                        <input id="subject" class="form-control mb-3" placeholder="Subject">
                        <textarea id="message" class="form-control mb-3" rows="5" placeholder="Pesan"></textarea>

                        <button type="button" onclick="sendEmail()" class="btn btn-orange w-100">
                            Kirim Pesan
                        </button>

                        <p id="success-msg" class="text-success mt-3 d-none">
                            ✔ Email berhasil terkirim!
                        </p>

                    </form>

                </div>
            </div>

            <!-- RIGHT SOCIAL -->
            <div class="col-md-6" data-aos="fade-left">

                <div class="p-4 bg-black rounded-3">

                    <h5 class="text-warning mb-3">Social Media</h5>

                    <a href="https://www.linkedin.com/in/mraffiahmadmuttaqin/" class="btn btn-outline-warning w-100 mb-3">LinkedIn</a>
                    <a href="https://github.com" class="btn btn-outline-warning w-100 mb-3">GitHub</a>
                    <a href="https://wa.me/6287824777342" class="btn btn-outline-warning w-100 mb-3">WhatsApp</a>

                </div>

            </div>

        </div>

    </div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-center text-secondary py-4 border-top border-warning">

    <h6 class="text-warning">Connect With Me</h6>

    <div class="d-flex justify-content-center gap-4 mb-3">

        <a href="https://www.linkedin.com/in/mraffiahmadmuttaqin/" class="text-secondary fs-4"><i class="bi bi-linkedin"></i></a>
        <a href="https://github.com" class="text-secondary fs-4"><i class="bi bi-github"></i></a>
        <a href="https://wa.me/6287824777342" class="text-secondary fs-4"><i class="bi bi-whatsapp"></i></a>

    </div>

    <div>© 2026 Raffi Ahmad Muttaqin. All rights reserved.</div>
</footer>

<!-- SCRIPT -->
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>

<script>
AOS.init({ duration: 800, once: true });

(function () {
    emailjs.init("7sfdN8MCNldB_ztru");
})();

function sendEmail() {
    emailjs.send("service_sspthk2", "template_71z38js", {
        name: document.getElementById("name").value,
        email: document.getElementById("email").value,
        subject: document.getElementById("subject").value,
        message: document.getElementById("message").value,
    })
    .then(() => {
        document.getElementById("success-msg").classList.remove("d-none");
        document.getElementById("contact-form").reset();
    })
    .catch(() => {
        alert("Gagal kirim email");
    });
}
</script>

</body>
</html>