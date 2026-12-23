<!DOCTYPE html>
<html lang="en">
<head>
    <title>Guidelines | Sirius Assets</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="Favicon.png">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body {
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
            margin: 30px 200px 0 200px;
            color: #6d7582;
        }
        .paragraph{
            margin: 0 200px 0 200px;
            line-height: 3rem;
            color: #6d7582;
        }
        p{
            font-size: 1.7rem;
            color: #6d7582;
        }
        li{
            font-size: 1.7rem;
            color: #6d7582;
        }
        .guide{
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
        .guide:active {
            box-shadow: inset 5px 5px 10px #a3b1c6, inset -5px -5px 10px #ffffff;
            background: #e0e5ec;  
            border: 1.5px solid #6d7582;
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
        @media (max-width: 800px) {
            h1{
                font-size: 2rem;
                margin-bottom: 10px;
            }
            .ad{
                transform: translateX(-100%);
            }
            .arrow{
                transform: translateX(-100%);
                padding: 0;
            }
            .navbar{
                display: flex;
                flex-direction: row;
                justify-content: center;
                align-items: center;
                width: 100%;
                font-size: 0.9rem;
            }
            p{
                font-size: 1.2rem; 
            }
            .paragraph{
                margin: 0 10px 0 10px;
            }
            h2{
                margin: 0 10px 0 10px;
            }
            .usage{
                margin: 0 20px 0 20px;
            }
            .own{
                margin: 0 20px 0 20px;
            }
            .footer{
                border-top-left-radius: 25px;
                border-top-right-radius: 25px;
            }
            .sunk-text{
                padding: 10px 24px;
                font-size: 0.8rem;
            }
            .guide{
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
            margin-top: auto;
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
        .last{
            padding-bottom: 80px;
        }
        .highlight{
            color: #c8412d;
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
                <span class="sunk-text"><a href="Browse.php">BROWSE</a></span>
                <span class="guide"><a href="Guidelines.php">GUIDELINES</a></span>
            </div>
        </div>
    </div>
    <h2>Guidelines</h2>
    <p class="paragraph">Using assets from this site is extremely permissive:</p>
    <ul class="paragraph">
        <li>You are free to use any of the assets made available for download on this site in your projects.</li>
        <li>You can use the assets in both commercial and non-commercial projects.</li>
        <li>You do <span class="highlight">NOT</span> need to credit this website or any person contributing thereto although anything that helps spread the word is always much appreciated.</li>
    </ul>
    <p class="paragraph last">Make sure that assets downloaded from this site are only distributed as apart of your creation and not as a standalone product. Simply redistributing the assets is <span class="highlight">NOT</span> allowed.</p>
    <div class="footer">
        <div class="usage">
            <p style="font-size: 1.1rem;color: #6d7582;">If you are unsure about how you<br> are allowed to use the assets<br> please see the <a href="Guidelines.php" style="color: #bfc9d1;cursor: pointer;">Usage Guidelines.</a></p>
        </div>
        <div class="own">
            <p style="color: #6d7582; font-size: 0.7rem; text-align: right;">POWERED BY</p>
            <p style="color: #6d7582;font-size: 2rem;">SIRIUS</p>
        </div>
    </div>    
</body>
</html>