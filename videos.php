<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="keywords" content="PsyHigh420AC,Gran Turismo7,GT7,gt7,gran turismo7,psyhigh420ac,Playstation5,PS5,playstation5,ps5">
        <title>MyGT7Page</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
        <style>
            body {
                text-align: center;
                font-family: Arial, Helvetica, sans-serif;
                margin: auto;
            }
            nav {
                background-color: #340ebe;
            }
    
            nav ul {
                list-style-type: none;
                margin: 0 auto; /* Zentriert die Navigation horizontal */
                padding: 0;
                display: flex; /* Horizontale Ausrichtung */
                justify-content: center; /* Links zentrieren */
                position: relative;
            }
    
            nav ul li {
                position: relative;
            }
    
            nav ul li a {
                display: block;
                color: white;
                text-decoration: none;
                padding: 14px 20px;
            }
    
            nav ul li a:hover {
                background-color: #df2323;
            }
    
            .submenu {
                display: none;
                position: absolute;
                top: 100%; /* Direkt unter dem Hauptlink */
                left: 0;
                background-color: #df2323;
                min-width: 160px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
                z-index: 1;
            }
    
            .submenu li {
                position: relative;
            }
    
            .submenu li a {
                padding: 10px 20px;
                color: white;
                background-color: #340ebe;
            }
    
            .submenu li a:hover {
                background-color: #df2323;
            }
    
            .submenu .submenu {
                left: 100%; /* Nächste Ebene rechts */
                top: 0;
            }
    
            nav ul li:hover > .submenu {
                display: block;
            }

            main h1 {
                font-size: 3em;
            }

            footer {
                padding: 10px;
                font-size: 1.25em;
                background: #340ebe;
                color: #ffffff;
            }
        </style>
    </head>
    <body>
        <header>
            <h1>Welcome to my Gran Turismo 7 Page</h1>
            <nav>
                <ul>
                    <li><a href="index.html">Home</a></li>
                    <li><a href="setup.html">My Setup</a></li>
                    <li>
                        <a href="infos.html">Infos</a>
                        <ul class="submenu">
                    <li>
                        <a href="tracks.html">Tracks</a>
                        <ul class="submenu">
                            <li><a href="lacuna seca.html">Laguna Seca</a></li>
                        </ul>
                    <li>
                        <a href="cars.html">Cars</a>
                        <ul class="submenu">
                            <li><a href="porsche rsr.html">Porsche RSR</a></li>
                        </ul>
                    <li>
                        <a href="tipps tricks">Tipps Tricks</a>
                        <ul class="submenu">
                            <li><a href="tracks tipps.html">Tracks</a></li>
                        </ul>
                    </ul>
                    <li><a href="videos.html">Videos</a></li>
                    <li><a href="about.html">About</a></li>
                    <li><a href="login register.html">Login/Register</a></li>
            </nav>
        </header>
        <main>
            <h1>News</h1>
        </main>
        <footer>&copy;2025 My Gran Turismo7 Page. All rights reserved.</footer>
    </body>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</html>