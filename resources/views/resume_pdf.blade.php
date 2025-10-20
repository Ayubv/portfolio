<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Ayub Ali Resume</title>
    <style>
        /* Font Setup using absolute path */
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 400;
            src: url("{{ storage_path('fonts/Poppins-Regular.ttf') }}") format('truetype');
        }
        @font-face {
            font-family: 'Poppins';
            font-style: normal;
            font-weight: 600;
            src: url("{{ storage_path('fonts/Poppins-SemiBold.ttf') }}") format('truetype');
        }

        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            padding: 0;
            color: #333;
            line-height: 1.5;
        }

        .container { width: 90%; margin: auto; padding: 20px; }
        h1, h2 { color: #1a202c; margin-bottom: 0.5em; }
        h1 { text-align: center; font-weight: 600; font-size: 32px; }
        h2 { font-weight: 600; font-size: 20px; margin-top: 20px; border-bottom: 2px solid #1a202c; padding-bottom: 5px; }

        .profile-photo {
            width: 150px;
            border-radius: 50%;
            display: block;
            margin: 0 auto 10px auto;
        }

        .contact-info { text-align: center; margin-bottom: 20px; }
        .contact-info p { margin: 2px 0; }

        .section { margin-bottom: 15px; }
        ul { padding-left: 20px; }
        li { margin-bottom: 5px; }

        .highlight { color: #007bff; font-weight: 600; }
        .skills span { display: inline-block; background: #007bff; color: white; padding: 4px 8px; border-radius: 4px; margin: 2px 2px 2px 0; font-size: 12px; }
        .experience li { margin-bottom: 10px; }
        .section-title { color: #007bff; }
    </style>
</head>
<body>
    <div class="container">
        <!-- Profile Section -->
        <img src="data:image/jpeg;base64,{{ base64_encode(file_get_contents(public_path('images/ayubxxxx.jpg'))) }}" alt="Ayub Ali" class="profile-photo">
        <h1>Ayub Ali</h1>
        <div class="contact-info">
         <p>Email: ayubdd99@gmail.com</p>
<p>Phone: +880 1727932008</p>
<p>Location: Dhaka, Bangladesh</p>
        </div>

        <!-- Profile -->
        <div class="section">
            <h2 class="section-title">Profile</h2>
            <p>Full-Stack Web Developer passionate about building <span class="highlight">scalable</span> and <span class="highlight">high-performance</span> web applications. Experienced in <span class="highlight">Laravel</span>, <span class="highlight">React</span>, and <span class="highlight">Inertia.js</span>.</p>
        </div>

  <!-- Education -->
        <div class="section">
            <h2 class="section-title">Education</h2>
            <ul>
                <li>BA pass course National Univercity Dhaka (2006)</li>
            </ul>
        </div>

        <!-- Experience -->
        <div class="section">
            <h2 class="section-title">Experience</h2>
            <ul class="experience">

                <li><strong>I am Frontend  and Backend Developer</strong> at Professional Outsourcing Training held in  (2020 ) – on Web desing and development-WDD conducted by Learning and Earning  Development Project ICT Division Dhaka</li>
                <li><strong>Serial No </strong> 59679</li>
                <li><strong>Training District </strong>Thakurgaon</li>
                
                <li><strong>Batch No </strong>234</li>
            </ul>
        </div>

        <!-- Skills -->
        <div class="section">
            <h2 class="section-title">Skills</h2>
            <div class="skills">

                <span>HTML5</span>
                <span>CSS3</span>
                <span>JavaScript</span>
                <span>Jquery</span>
                <span>Bootstrap</span>
                <span>Tailwind CSS</span>
                <span>React</span>
                <span>PHP</span>
                 <span>Laravel</span>

                <span>MySQL</span>



            </div>
        </div>




    </div>
</body>
</html>
