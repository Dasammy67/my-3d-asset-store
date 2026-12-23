<!DOCTYPE html>
<html lang="en">
<head>
    <title>Romanian Court Pack | Sirius Assets</title>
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
        p{
            color: #6d7582;
            font-size: 1.7rem;
        }
        .sunk-text-a {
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
        .sunk-text-a:active {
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
        a{
            color: #6d7582;
            text-decoration: none;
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
        .high{
            color: #6d7582;
        }
        .alias{
            font-size: 1.1rem;
            color: #bfc9d1;
            text-align: right;
        }
        .item{
            width: 1000px;
            height: 628px;
            padding: 50px;
        }
        .item1{
            width: 400px;
            height: 400px;
            padding: 50px;
            margin-bottom: 10px;
        }
        .item2{
            width: 300px;
            height: 400px;
            padding: 50px;
            margin-bottom: 10px;
        }
        .item3{
            width: 400px;
            height: 400px;
            padding: 50px;
            margin-bottom: 10px;
        }
        img:hover{
            cursor: pointer;
            /* transform: scale(1.02);
            transition: transform 0.3s ease; */
        }
        .item, img{
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }
        .sub{
            font-size: 3rem;
            text-align: left; 
            margin: 0 40px 0 40px;
            margin-bottom: 30px;
        }
        .description{
            display: flex;
            flex-direction: row;
            margin: 0 40px 0 40px;
            gap: 50px;
        }
        .description-text{
            width: 50%;
        }
        .description p,li{
            font-size: 1.4rem;
        }
        .payment-options{
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 400px;
            margin: 0 40px 50px 40px;
        }
        .confirm{
            width: 250%;
            height: 8vh;
            font-size: 1.4rem;
            border: none;
            outline: none;
            text-align: center;
            line-height: 8vh;
            display: inline-block;
            color: #6d7582;
            cursor: pointer;
            background: #e5e5e5;
            border-radius: 20px;
            box-shadow: 10px 10px 20px #a3b1c6, -10px -10px 20px #ffffff;
        }
        .pays{
            display: flex;
            width: 100%;
        }
        .pay{
            width: 50%;
            height: 8vh;
            font-size: 1.2rem;
            margin: 0 5px 0 5px;
            border: none;
            outline: none;
            display: inline-block;
            color: #6d7582;
            transition: box-shadow 0.3s ease, background-color 0.2s;
            cursor: pointer;
            background: #e5e5e5;
            border-radius: 20px;
            box-shadow: 10px 10px 20px #a3b1c6, -10px -10px 20px #ffffff;
        }
        .pay.selected{
            background-color: lightcoral;
            color: #6d7582;
            font-weight: bold;
        }
        .pay:active{
            box-shadow: inset 5px 5px 10px #a3b1c6, inset -5px -5px 10px #ffffff;
            background: #e0e5ec;
        }
        .thief:active{
            box-shadow: inset 5px 5px 10px #a3b1c6, inset -5px -5px 10px #ffffff;
            background: #e0e5ec;
        }
        .thief.selected {
            background-color: lightcoral;
            color: #6d7582;
            font-weight: bold;
        }
        .thief{
            width: 80%;
            height: 8vh;
            font-size: 1.2rem;
            border: none;
            outline: none;
            color: #6d7582;
            margin: 0 5px 0 5px;
            cursor: pointer;
            background: #e5e5e5;
            border-radius: 20px;
            box-shadow: 10px 10px 20px #a3b1c6, -10px -10px 20px #ffffff;
        }
        img{
            width: 100%;
            height: 100%;
            object-fit: contain;
            display: block;
        }
        .own{
            line-height: 0.5rem;
            margin: 0 20px 0 20px;
        }
        .usage{
            margin: 0 20px 0 20px;
        }        
        .footer{
            display: flex;
            justify-content: space-between;
            padding: 15px 0;       
            color: #6d7582;    
            background: #e5e5e5;
            box-shadow: inset 5px 5px 15px rgba(0, 0, 0, 0.1);
        }
        .credit {
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 60px 0 30px 0;
        }
        .credit-inner {
            display: flex;
            flex-direction: row;
            align-items: center;
            gap: 32px;
            background: rgba(255,255,255,0.04);
            border-radius: 18px;
            padding: 32px 48px;
            box-shadow: 0 4px 24px 0 rgba(0,0,0,0.10);
        }
        .credit-indicator {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }
        .credit-label {
            font-size: 1.1rem;
            color: #6d7582;
            font-weight: 600;
            letter-spacing: 1px;
        }
        .credit-arrow {
            width: 48px;
            height: 48px;
            object-fit: contain;
            padding: 10px;
            background-color: #cacacaff;
            border-radius: 8px;
        }
        .credit-pic {
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .credit-photo {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid #6d7582;
            box-shadow: 0 2px 12px 0 rgba(0,0,0,0.10);
        }
        .credit-resume {
            display: flex;
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }
        .credit-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: #6d7582;
        }
        .credit-bio {
            font-size: 1.1rem;
            color: #6d7582;
            max-width: 320px;
        }
        .gallery-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 40px 0 30px 0;
        }
        .main-image {
            width: 1000px;
            max-width: 95vw;
            margin-bottom: 18px;
        }
        .main-image img {
            width: 100%;
            height: 420px;
            object-fit: cover;
            border-radius: 18px;
            box-shadow: 0 4px 24px 0 rgba(0,0,0,0.10);
        }
        .gallery-thumbs {
            display: flex;
            gap: 18px;
            justify-content: center;
        }
        .gallery-thumbs .thumb {
            width: 180px;
            height: 120px;
            object-fit: cover;
            border-radius: 10px;
            box-shadow: 0 2px 8px 0 rgba(0,0,0,0.08);
            border: 2px solid #ffd70022;
            transition: border 0.2s;
        }
        .gallery-thumbs .thumb:hover {
            border: 2px solid #6d7582;
        }
        .product-card {
            background: rgba(255,255,255,0.04);
            border-radius: 18px;
            box-shadow: 0 4px 24px 0 rgba(0,0,0,0.10);
            padding: 32px 48px;
            margin: 40px auto 30px auto;
            max-width: 1100px;
        }
        .description-flex {
            display: flex;
            flex-direction: row;
            gap: 48px;
            margin-bottom: 32px;
        }
        .description-list ul {
            margin-bottom: 0;
        }
        .shadow{
            outline: none;
            background: #e5e5e5;
            border-radius: 20px;
            box-shadow: 10px 10px 20px #a3b1c6, -10px -10px 20px #ffffff;
            text-align: center;
        }
        @media (max-width: 800px) {
            h1{
                font-size: 2rem;
                margin-bottom: 10px;
            }
            .sub{
                font-size: 2.25rem;
            }
            .item{
                width: 100%;
                height: auto;
                display: block;
                max-width: 100%;
                padding: 0;
                margin: 0 20px 0 20px;
            }
            .description-text{
                width: 100%;
            }
            .navbar{
                display: flex;
                flex-direction: row;
                justify-content: center;
                align-items: center;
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
            .sunk-text-a{
                font-size: 0.8rem;
                margin: 0;
                padding: 10px;
            }
            .sunk-text{
                font-size: 0.8rem;
                margin: 0;
                padding: 10px;
            }
            .payment-options{
                flex-direction: column;
                gap: 20px;
                align-items: center;
                justify-content: center;
            }
            .confirm{
                place-self: center;
                text-align: center;
                line-height: 7vh;
                width: 120%;
            }
            .credit-inner {
                flex-direction: column;
                align-items: center;
                padding: 24px 10px;
                gap: 18px;
            }
            .credit-resume {
                align-items: center;
                text-align: center;
            }
            .credit-bio {
                max-width: 90vw;
            }
            .credit-arrow{
                transform: rotate(60deg);
                animation: transform forwards;
                transition: all 4s ease-in-out;
            }
            .main-image {
                width: 100vw;
            }
            .gallery-thumbs .thumb {
                width: 28vw;
                height: 18vw;
                min-width: 90px;
                min-height: 60px;
                max-width: 180px;
                max-height: 120px;
            }
            .product-card {
                margin: 0 10px 0 10px;
                padding: 18px 4vw;
            }
            .description-flex {
                flex-direction: column;
                gap: 18px;
            }
            .pay{
                padding: 0 10px;
                width: 100%;
            }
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
            <div class="d-flex justify-content-center col-md-12 gap-5 navbar">
                <p class="d-inline sunk-text-a"><a href="romanian-court.php">Romanian Court</a></p>
                <p class="d-inline sunk-text"><a href="lamp.php">Lamp</a></p>
                <p class="d-inline sunk-text"><a href="box-factory-loop.php">Box Factory Loop</a></p>
            </div>
        </div>
    </div>
    <div class="gallery-section">
    <div class="main-image">
        <img src="Screenshot 2025-06-18 120604.png" alt="A Roman Court" class="img">
    </div>
    <div class="gallery-thumbs">
        <img src="Screenshot 2025-08-29 133056.png" alt="Stack of boxes" class="thumb">
        <img src="Screenshot 2025-08-29 133200.png" alt="Vase of green life" class="thumb">
        <img src="Screenshot 2025-08-29 133228.png" alt="Court Room" class="thumb">
    </div>
</div>
<div class="product-card">
    <h2 class="sub">Romanian Court Pack</h2>
    <div class="description-flex">
        <div class="description-text">
            <p>All models are optimized for performance and come with textures included. They are suitable for use in games, simulations, and visualizations.</p>
            <p>Feel free to browse and download the pack for your next project!</p>
        </div>
        <div class="description-list">
            <p style="font-size: larger;">Contains:</p>
            <ul>
                <li>Romanian Court Room</li>
                <li>Stack of Crates</li>
                <li>Vase with Greenery</li>
                <li>Isometric House</li>
            </ul>
        </div>
    </div>
    <div class="payment-options">
        <div>
            <button class="confirm d-flex justify-content-center text-center" style="font-family: 'Arial';">Pay what you want!</button>
        </div>
        <div class="pays d-flex justify-content-center" style="font-family: 'Arial';">
            <button class="pay" id="pay2">$2</button>
            <button class="pay" id="pay5">$5</button>
            <button class="pay" id="pay10">$10</button>
            <button class="pay" id="pay20">$20</button>
            <button class="thief" id="pay0">$0</button>
        </div>
    </div>
</div>
    <div class="credit">
        <div class="credit-inner">
            <div class="credit-indicator">
                <span class="credit-label">Made by</span>
                <img src="CurvedArrow.png" alt="arrow" class="credit-arrow">
            </div>
            <div class="credit-pic">
                <img src="Snapchat-2074171882.jpg" alt="photo of creator" class="credit-photo">
            </div>
            <div class="credit-resume">
                <span class="credit-name">Samson Irefin</span>
                <span class="credit-bio">Hey there! My name's Sam. I'm a 3D artist from Nigeria, and I enjoy spending each day learning something new!</span>
            </div>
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
    <script>
    // Payment button logic
    const payButtons = document.querySelectorAll('.pay');
    const thiefButton = document.querySelector('.thief');
    const confirmBtn = document.querySelector('.confirm');
    // Set $2 as selected by default
    document.getElementById('pay2').classList.add('selected');

    function resetButtons() {
        payButtons.forEach(btn => btn.classList.remove('selected'));
        thiefButton.classList.remove('selected');
    }

    payButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            resetButtons();
            this.classList.add('selected');
            confirmBtn.textContent = 'Pay what you want!';
        });
    });
    thiefButton.addEventListener('click', function() {
        resetButtons();
        this.classList.add('selected');
        confirmBtn.textContent = 'Grab it for free!';
    });

    confirmBtn.addEventListener('click', function() {
        if (thiefButton.classList.contains('selected')) {
            window.location.href = 'backend/download.php?file=Isometric%20house.blend';
        }
    });
    </script>
</body>
</html>