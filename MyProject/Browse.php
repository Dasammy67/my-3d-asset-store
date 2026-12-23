<!DOCTYPE html>
<html lang="en">
<head>
    <title>Browse | Sirius Assets</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="Favicon.png">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        html, body {
            height: 100%;
        }
        body {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            font-family: 'Roboto-Thin';
            font-size: 2rem;
            font-weight: 100;
            background: #e5e5e5;
            margin: 0;
            padding: 0;
            color: #6d7582;
        }
        @font-face {
            font-family: 'Roboto-Thin';
            src: url('Roboto-Thin.ttf') format('truetype');
            font-weight: normal;
            font-style: normal;
        }
        h1{
            font-size: 4rem;
            padding-top: 30px;
            color: #6d7582;
            letter-spacing: 1px;
        }
        h2{
            font-size: 3rem;
            margin: 0 200px 0 200px;
            margin-bottom: 0;
            text-transform: uppercase;
            color: #6d7582;
        }
        p{
            font-size: 1.7rem;
            color: #6d7582;
        }       
        .browse{
            display: inline-block;
            color: #6d7582;
            padding: 4px 18px;
            margin: 0 8px;
            transition: box-shadow 0.3s ease, background-color 0.2s;
            cursor: pointer;
            outline: none;
            background: #e5e5e5;
            border: 2px solid #6d7582;
            border-radius: 20px;
            box-shadow: 10px 10px 20px #a3b1c6, -10px -10px 20px #ffffff;
        }
        .browse:active{
            box-shadow: inset 5px 5px 10px #a3b1c6, inset -5px -5px 10px #ffffff;
            background: #e0e5ec; 
            border: 1.5px solid #6d7582;           
        }
        .item{
            width: 1120px;
            height: 628px;
            padding: 50px;
            margin: 0 110px 0 110px;
        }
        .img:hover{
            cursor: pointer;
        }
        .item img{
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }
        .sunk-text {
            display: inline-block;
            color: #6d7582;
            padding: 4px 18px;
            margin: 0 8px;
            transition: box-shadow 0.3s ease, background-color 0.2s;
            cursor: pointer;
            outline: none;
            background: #e5e5e5;
            border-radius: 20px;
            box-shadow: 10px 10px 20px #a3b1c6, -10px -10px 20px #ffffff;
        }
        .sunk-text:active {
            box-shadow: inset 5px 5px 10px #a3b1c6, inset -5px -5px 10px #ffffff;
            background: #e0e5ec;  
            border: 1.5px solid #6d7582;
        }
        .navbar {
            padding: 10px 0 30px 0;
            margin-top: -30px;
            gap: 12px;
        }
        .own{
            line-height: 0.5rem;
        }
        .header{
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 10px;
            margin-bottom: 30px;
            line-height: 0;
        }
        .carousel{
            margin-top: 40px;
        }
        @media (max-width: 800px) {
            h1{
                font-size: 2rem;
                margin-bottom: 10px;
            }
            .item{
                width: 100%;
                height: auto;
                display: block;
                max-width: 100%;
                padding: 20px 0 130px 0;
                margin: 0;
            }
            .navbar{
                display: flex;
                flex-direction: row;
                justify-content: center;
                align-items: center;
                width: 100%;
                font-size: 0.9rem;
            }
            h2{
                font-size: 1.3rem;
            }
            p{
                font-size: 1.2rem; 
            }
            .usage{
                margin: 0 20px 0 20px;
            }
            .own{
                margin: 0 20px 0 20px;
            }
            .footer{
                margin-top: 150px;
                border-top-left-radius: 25px;
                border-top-right-radius: 25px;
            }
            .sunk-text{
                padding: 10px 24px;
                font-size: 0.8rem;
            }
            .browse{
                padding: 10px 24px;
                font-size: 0.8rem;
            }
        }
        a{
            color: #6d7582;
            text-decoration: none;
        }
        .footer{
            padding: 30px 0;
            display: flex;
            justify-content: space-between;       
            color: #6d7582;    
            background: #e5e5e5;
            box-shadow: inset 5px 5px 15px rgba(0, 0, 0, 0.1);
        }
        .usage{
            text-align: left;
            margin: 0 20px 0 20px;
        }
        .own{
            text-align: right;
            margin: 0 20px 0 20px;
        }
        .alias{
            font-size: 1.1rem;
            color: #bfc9d1;
            text-align: right;
        }
        .high{
            color: #6d7582;
        }
    </style>
</head>
<body>
    <div class="header">
        <a href="Index.php"><img src="Favicon.png" alt="My Website Logo" style="width: 80px; height: 80px;"></a>
        <div class="header-text">
            <h1 style="cursor: pointer;"><span></span><a href="Index.php">SIRIUS ASSETS</a></h1>
            <p class="alias">POWERED BY <span class="high">SIRIUS</span></p>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <div class="navbar d-flex justify-content-center align-items-center">
                <span class="sunk-text"><a href="Index.php">INTRO</a></span>
                <span class="browse"><a href="Browse.php">BROWSE</a></span>
                <span class="sunk-text"><a href="Guidelines.php">GUIDELINES</a></span>
            </div>
        </div>
    </div>
    
        <div id="carouselExampleIndicators" class="carousel slide" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <a href="romanian-court.php">
                        <img src="Screenshot 2025-06-18 120604.png" class="d-block w-100" alt="Romanian Court Environment">
                    </a>
                    <div class="carousel-caption d-block">
                        <h2 style="color: #31302cff;">Romanian Court Environment</h2>
                    </div>
                </div>
                <div class="carousel-item">
                    <a href="box-factory-loop.php">
                        <img src="Factory.png" class="d-block w-100" alt="Cube loop Factory">
                    </a>
                    <div class="carousel-caption d-block">
                        <h2 style="color: #31302cff;">Cube loop Factory</h2>
                    </div>
                </div>
                <div class="carousel-item">
                    <a href="lamp.php">
                        <img src="TexturedLamp.png" class="d-block w-100" alt="Textured Lamp">
                    </a>
                    <div class="carousel-caption d-block">
                        <h2 style="color: #31302cff;">Textured Lamp</h2>
                    </div>
                </div>
            </div>
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        </div>
    <div class="footer">
        <div class="usage">
            <p style="font-size: 1.1rem;color: #6d7582;">If you are unsure about how you<br> are allowed to use the assets<br> please see the <a href="Guidelines.php" style="color:#bfc9d1;cursor: pointer;">Usage Guidelines.</a></p>
        </div>
        <div class="own">
            <p style="color: #6d7582; font-size: 0.7rem; text-align: right;">POWERED BY</p>
            <p style="color: #6d7582;font-size: 2rem;">SIRIUS</p>
        </div>
    </div>
</body>
</html>
