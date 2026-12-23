
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyNest</title>
    <link rel="stylesheet" href="index.css">
</head>
<body>

    <!-- Website header -->
    <header>
        <h1>Niharika Khadka Website </h1>
        <p>Your place to learn new things</p>
    </header>

    <!-- Navigation menu -->
    <nav>
        <a href="#home">Home</a>
        <a href="#courses">Courses</a>
        <a href="#resources">Resources</a>
        <a href="#media">Media</a>
        <a href="#about">About</a>
    </nav>

    <!-- Main content -->
    <main>

        <!-- Welcome section -->
        <section id="home" class="welcome">
            <h2>Welcome to StudyNest!</h2>
            <p>StudyNest is a learning website where students can find useful study materials,
            tutorials and information to help them learn.</p>

            <figure>
                <img src="https://images.unsplash.com/photo-1523580846011-d3a5bc25702b?auto=format&fit=crop&w=900&q=80"
                     alt="Students studying together">
                <figcaption>Students learning and working together.</figcaption>
            </figure>
        </section>

        <!-- Courses section -->
        <section id="courses">
            <h2>Our Learning Areas</h2>

            <div class="course-container">
                <article class="course">
                    <img src="https://images.unsplash.com/photo-1516321318423-f06f85e504b3?auto=format&fit=crop&w=700&q=80"
                         alt="Computer and programming">
                    <h3>Web Development</h3>
                    <p>Learn about HTML, CSS and how websites are created.</p>
                </article>

                <article class="course">
                    <img src="https://iicteducation.com/wp-content/uploads/2023/09/computer.jpg"
                         alt="Computer network technology">
                    <h3>Computer Networks</h3>
                    <p>Learn about computers, networks and internet connections.</p>
                </article>

                <article class="course">
                    <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=700&q=80"
                         alt="Study planning notebook">
                    <h3>Study Skills</h3>
                    <p>Improve your time management and study habits.</p>
                </article>
            </div>
        </section>

        <!-- Resources section -->
        <section id="resources">
            <h2>Useful Learning Resources</h2>
            <ul>
                <li><a href="https://developer.mozilla.org/en-US/docs/Web/HTML" target="_blank">HTML Learning Guide</a></li>
                <li><a href="https://developer.mozilla.org/en-US/docs/Web/CSS" target="_blank">CSS Learning Guide</a></li>
                <li><a href="https://www.w3schools.com/" target="_blank">W3Schools</a></li>
                <li><a href="https://www.khanacademy.org/" target="_blank">Khan Academy</a></li>
            </ul>
        </section>

        <!-- Video and audio section -->
        <section id="media">
            <h2>Learning with Media</h2>

            <h3>Sample Video</h3>
            <video controls>
                <source src="https://interactive-examples.mdn.mozilla.net/media/cc0-videos/flower.mp4" type="video/mp4">
                Your browser does not support video.
            </video>

            <h3>Sample Audio</h3>
            <audio controls>
                <source src="https://www.soundhelix.com/examples/mp3/SoundHelix-Song-1.mp3" type="audio/mpeg">
                Your browser does not support audio.
            </audio>
        </section>

        <!-- Sidebar -->
        <aside id="about">
            <h2>Study Tips</h2>
            <p>Remember to:</p>
            <ul>
                <li>Make a study timetable.</li>
                <li>Take short breaks.</li>
                <li>Keep your notes organised.</li>
                <li>Practice what you learn.</li>
            </ul>
        </aside>

    </main>

    <!-- Footer -->
    <footer>
        <p>StudyNest - Student Learning Platform</p>
        <p>Created for Week 1 Workshop</p>
    </footer>

</body>
</html>
