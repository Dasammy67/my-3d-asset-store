<!DOCTYPE html>
<html lang="en">
<head>
  <title>Home | Sirius Assets</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="icon" type="image/png" href="Favicon.png">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <style>
        body {
            font-family: 'Roboto-Thin';
            font-size: 9rem;
            font-weight: 100;
            background-color: #e5e5e5;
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
        p{
            color: #bfc9d1;
            font-size: 1.7rem;
        }
        .intro{
            color: #6d7582;
            padding: 4px 18px;
            font-size: 2rem;
            cursor: pointer;
            outline: none;
            margin: 0 8px;
            display: inline-block;
            background: #e5e5e5;
            border: 2px solid #6d7582;
            border-radius: 20px;
            box-shadow: 10px 10px 20px #a3b1c6, -10px -10px 20px #ffffff;
        }
        .intro:active {
            box-shadow: inset 5px 5px 10px #a3b1c6, inset -5px -5px 10px #ffffff;
            background: #e0e5ec;
            border: 1.5px solid #6d7582;
        }
        .info{
            font-size: 4rem;
            line-height: 70px;
            letter-spacing: 0.2rem;
            background: #e5e5e5;
            padding-bottom: 30px;
            font-family: 'Courier New', Courier, monospace;
            color: #6d7582;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            outline: none;
        }
        .info-bg{
            background: #e5e5e5;
            padding: 20px 20px 60px 20px;
            box-shadow: inset -5px -5px 15px rgba(0, 0, 0, 0.1);
        }
        .browse{
            border: none;
            padding: 10px 20px;
            font-size: 1.7rem;
            cursor: pointer;
            place-self: center;
            z-index: 2;
            transition: all 0.3s ease;
            outline: none;
            transform: translateY(-30px);
            box-shadow: 10px 10px 20px #a3b1c6, -10px -10px 20px #ffffff;
            font-family: 'Arial', sans-serif;
            color: #6d7582;
            background: #e5e5e5;
            border: 3px solid #6d7582;
            border-radius: 20px;
        }
        .browse:active{
            border: none;
            box-shadow: inset 5px 5px 10px #a3b1c6, inset -5px -5px 10px #ffffff;
            background: #e0e5ec;
        }
        .sunk-text {
            display: inline-block;
            color: #6d7582;
            font-size: 2rem;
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
        .desi{
            margin: 20px 0;
            color: #6d7582;
            padding: 4px 28px;
            cursor: pointer;
            outline: none;
            display: inline-block;
            background: #e5e5e5;
            border-radius: 15px;
            box-shadow: 10px 10px 20px #a3b1c6, -10px -10px 20px #ffffff;
        }
        .desi:active {
            box-shadow: inset 5px 5px 10px #a3b1c6, inset -5px -5px 10px #ffffff;
            background: #e0e5ec;
            border: 1.5px solid #6d7582;
        }
        .navbar {
            padding: 10px 0 30px 0;
            margin-top: -30px;
            gap: 12px;
        }
        .collage{
            display: flex;
            justify-content: center;
            align-items: center;
        }
        .item{
            width: 1120px;
            height: 628px;
            padding: 50px;
        }
        .img:hover{
            cursor: pointer;
            transform: scale(1.02);
            transition: transform 0.3s ease;
        }
        .item img{
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }
        .ad{
            transform: translateX(60px);
            font-size: 2rem;
            font-family: cursive;
            transition: transform 0.4s ease-in-out;
        }
        .arrow{
            padding: 10px;
            transform: translateY(-100px)translateX(70px);
            transition: transform 0.4s ease-in-out;
            background-color: #cacacaff;
            border-radius: 8px;
        }
        .Title{
            font-size: 1.4rem;
            color: #6d7582;
        }      
        .paragraph{
            font-size: 1.1rem;
            color: #6d7582;
            margin-bottom: -80px;
        }
        .own{
            line-height: 0.5rem;
            margin: 0 20px 0 20px;
        }
        .usage{
            margin: 0 20px 0 20px;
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
            .info{
                font-size: 1.6rem;
                line-height: 1.5;
            }
            .item{
                width: 100%;
                height: auto;
                display: block;
                max-width: 100%;
                padding: 0;
                margin-right: 50px;
                transform: scale(1.02);
                transition: transform 0.3s ease;
            }
            .navbar{
                display: flex;
                flex-direction: row;
                justify-content: center;
                align-items: center;
            }
            p{
                font-size: 1.2rem;       
                color: #6d7582; 
            }
            .usage{
                margin: 0 20px 0 20px;
            }
            .own{
                margin: 0 20px 0 20px;
            }
            .Title{
                font-size: 2rem;
            }
            .paragraph{
                font-size: 1.2rem;
                letter-spacing: 0.1px; 
            }
            .footer{
                border-top-left-radius: 25px;
                border-top-right-radius: 25px;
            }
            .npc{
                flex-direction: column;
                gap: 20px;
                text-align: center;
                padding: 20px 0;
            }
            .sunk-text{
                padding: 10px 24px;
                font-size: 0.8rem;
            }
            .intro{
                padding: 10px 24px;
                font-size: 0.8rem;
            }
        }
        .npc{
            display: flex;
            justify-content: space-evenly;
            font-family: 'Courier New', Courier, monospace;
            padding: 50px;
            width: 100%;
            flex: 1;
        }
        a{
            color: #6d7582;
            text-decoration: none;
        }
        .footer{
            display: flex;
            justify-content: space-between;       
            color: #6d7582;    
            background: #e5e5e5;
            padding: 40px 20px 20px 20px;
            box-shadow: inset 5px 5px 15px rgba(0, 0, 0, 0.1);
        }
        .high{       
            color: #6d7582;
        }
        .alias{
            font-size: 1.1rem;
            color: #bfc9d1;
            text-align: right;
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
            <div class="d-flex justify-content-center align-item-center navbar">
                <span class="intro"><a href="Index.php">INTRO</a></span>
                <span class="sunk-text"><a href="Browse.php">BROWSE</a></span>
                <span class="sunk-text"><a href="Guidelines.php">GUIDELINES</a></span>
            </div>
        </div>
    </div>
    <div class="container-fluid text-center info-bg">
        <p class="info">PAY WHAT YOU WANT <br> or get it for free</p>
    </div>
    <p class="browse d-flex justify-content-center"><a href="Browse.php">Start Browsing</a></p>
    <div class="collage">
        <div class="left-ad">
            <p class="ad">Hot</p>
            <img src="CurvedArrow.png" alt="An Arrow" class="arrow">
        </div>
        <div class="item d-flex justify-content-center">
            <img src="Screenshot 2025-06-18 120604.png" alt="A Roman Court" class="img">
        </div>
    </div>
    <div class="npc">
        <div>
            <p style="font-weight: 900;" class="Title">Quality</p>
            <p class="paragraph">All assets are custom made and<br> come packaged, polished and<br> error-free.</p>
            <p style="color: #6d7582;cursor: pointer;" class="desi"><a href="Browse.php">Start Browsing</a></p>
        </div>
        <div>
            <p style="font-weight: 900;" class="Title">Free to use</p>
            <p class="paragraph">You can use the assets in your<br> projects both commercially and<br> non-commercially.</p>
            <p style="color: #6d7582;cursor: pointer;" class="desi"><a href="Guidelines.php">Usage Guidelines</a></p>
        </div>
        <div>
            <p style="font-weight: 900;" class="Title">Easy to use</p>
            <p class="paragraph">Everything is set up to work<br> right out the gate. Check out<br> my videos.</p>
            <p style="color: #6d7582;cursor: pointer;" class="desi"><a href="#">Watch Tutorials</a></p>
        </div>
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