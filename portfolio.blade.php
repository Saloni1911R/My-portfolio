<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Portfolio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="navbar">
    <div class="logo">
        <h2>Saloni Ramavat</h2>
    </div>

    <div class="navitem">
        <a href="#home"><i class="fas fa-home"></i></a>
        <a href="#projects"><i class="fas fa-briefcase"></i></a>
        <a href="#about"><i class="fas fa-user"></i></a>
        <a href="#contact"><i class="fas fa-envelope"></i></a>
    </div>
    </div>
    

    <section id="home">
    <div class="home-content">
        <h1>Hello, I'm Saloni Ramavat</h1>
        <p>Welcome to my portfolio website! &nbsp;ICT Student | Web Developer | Cybersecurity Enthusiast</p>
        <a href="{{ asset('resume.pdf') }}" download>
            <i class="fa-solid fa-download"></i>download my resume
        </a>
    </div>
    </section>
    <h1>Projects</h1>
    <section id="projects">
        <div class="project">
            <h2>Pinaura Website</h2>
            <p>A Pinterest-inspired web application that allows users to explore and share visual content. The project focuses on user-friendly design, responsive layouts, and dynamic web functionality.</p>
        </div>
        <div class="project">
            <h2>College Management System</h2>
            <p>A web-based system designed to manage student and academic information efficiently. It helps organize records, streamline administrative tasks, and improve data management.</p>
        </div>
        <div class="project">
            <h2>Desktop Notifier</h2>
            <p>A desktop notification application that displays alerts and reminders to users. The project demonstrates Python automation anduser-friendly notification management.</p>
        </div>

    </section>
    <section id="about">
        <h1>About Me</h1>
        <p>I am an ICT student with an interest in web development and cybersecurity. I enjoy creating websites, learning programming languages, and building projects that solve real-world problems. My goal is to continuously improve my skills and grow as a software developer.</p>
    </section>

    <section id="contact">
        <h1>Contact</h1>
        <p>Feel free to reach out to me at:</p>
        <a href="mailto:saloniramavat5@gmail.com">saloniramavat5@gmail.com</a>
        </br>
        <a href="https://www.linkedin.com/in/saloni-ramavat-782844333/" target="_blank">
            <i class="fa-brands fa-linkedin"></i>LinkedIn
        </a>
        </br>
        <a href="http://github.com/Saloni1911R" target="_blank">
            <i class="fa-brands fa-github"></i>GitHub
        </a>
    </section>
</body>
</html>