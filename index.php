 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Starbucks Coffee Company</title>
     <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background: #fff;
            color: #4a4a4a;
        }
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 40px;
            border-bottom: 1px solid #eee;
        }
        header .logo img {
            width: 50px;
            height: auto;
        }
        nav {
            display: flex;
            gap: 25px;
            font-weight: bold;
        }
        nav a {
            text-decoration: none;
            color: #000;
        }
        .buttons {
            display: flex;
            gap: 10px;
        }
        .buttons button {
            border-radius: 30px;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            font-weight: 600;
        }
        .sign-in {
            background: none;
            border: 1px solid #000;
            color: #000;
        }
        .join-now {
            background: #000;
            color: #fff;
        }
        .store-locator {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            font-weight: 600;
        }
        .store-locator svg {
            fill: #000;
            width: 16px;
            height: 16px;
        }
        .section-fall {
            display: flex;
            background: #f7f1e9;
            padding: 40px;
            gap: 40px;
            align-items: center;
        }
        .section-fall img {
            max-width: 45%;
            border-radius: 0px;
            box-shadow: 0 4px 12px rgb(0 0 0 / 0.1);
        }
        .section-fall-content {
            max-width: 50%;
            color: #6d4c34;
            font-weight: 500;
        }
        .section-fall-content h2 {
            font-weight: 700;
            margin-bottom: 15px;
        }
        .section-fall-content p {
            font-weight: 400;
            margin-bottom: 25px;
            line-height: 1.5;
            font-size: 1.1rem;
        }
        .btn-menu {
            background: #00704a;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
        }
        .footer-info {
            padding: 40px 60px;
            font-size: 0.9rem;
            text-align: center;
            max-width: 900px;
            margin: auto;
        }
        .footer-info p {
            margin-bottom: 20px;
        }
        footer {
            border-top: 1px solid #ddd;
            padding: 40px 60px;
            font-size: 14px;
            color: #555;
        }
        footer .footer-links {
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            max-width: 1200px;
            margin: auto;
        }
        footer .footer-links div {
            flex: 1 1 150px;
            margin: 20px 10px;
        }
        footer .footer-links h3 {
            font-weight: 600;
            margin-bottom: 10px;
        }
        footer .footer-links a {
            text-decoration: none;
            color: #777;
            display: block;
            margin: 6px 0;
        }
        footer .social-icons {
            max-width: 900px;
            margin: 20px auto;
            display: flex;
            gap: 15px;
            justify-content: center;
        }
        footer .social-icons a {
            display: inline-block;
            width: 30px;
            height: 30px;
            color: black;
            text-align: center;
            line-height: 30px;
            font-size: 18px;
            background: #eee;
            border-radius: 50%;
            text-decoration: none;
        }
        footer .copyright {
            text-align: center;
            margin-top: 30px;
            color: #999;
        }
    </style>
</head>
<body>

<header>
    <div class="logo">
        <img src="assets/starbucks__hyrule__logo_by_lammypepsi_dk8js1p.png" alt="Starbucks Logo">
    </div>
    <nav>
        <a href="#">MENU</a>
        <a href="#">REWARDS</a>
        <a href="#">GIFT CARDS</a>
    </nav>
    <div class="store-locator">
        <svg viewBox="0 0 24 24"><path d="M12 2c-3.866 0-7 3.134-7 7 0 5.25 7 13 7 13s7-7.75 7-13c0-3.866-3.134-7-7-7zm0 9.5c-1.378 0-2.5-1.122-2.5-2.5S10.622 6.5 12 6.5s2.5 1.122 2.5 2.5-1.122 2.5-2.5 2.5z"/></svg>
        Find a store
    </div>
</header>

<section class="section-fall">
    <img src="assets/pic_1.jpg" alt="Starbucks Fall Drinks">
    <div class="section-fall-content">
        <h2>Fall. Starts. Now.</h2>
        <p>Our fall flavors are officially here. Time for all things pumpkin and pecan, including the new Pecan Oatmilk Cortado.</p>
        <button class="btn-menu">View the menu</button>
    </div>
</section>

<section class="footer-info">
    <p>*Valid for new Starbucks Rewards members for 7 days from sign up. Coupon will be available in the offers tab of your Starbucks app following sign up and may take up to 48 hours to arrive. Good at participating U.S. stores for a handcrafted menu-sized beverage ($8 max value) with qualifying purchase. Qualifying purchase excludes alcohol, Starbucks Card and Card reloads. Limit one. Cannot be combined with other offers or discounts. Excludes delivery services. Sign up by 9/28/2025.</p>
    <p>**Free refills of hot and iced brewed coffee and tea during same store visit. Excludes Cold Brew, Nitro Cold Brew, Iced Tea Lemonade, and flavored Iced Tea and Starbucks Refreshers® base. At participating stores.</p>
</section>

<footer>
    <div class="footer-links">
        <div>
            <h3>About Us</h3>
            <a href="#">Our Company</a>
            <a href="#">Our Coffee</a>
            <a href="#">About Starbucks</a>
            <a href="#">Starbucks Archive</a>
            <a href="#">Investor Relations</a>
            <a href="#">Customer Service</a>
            <a href="#">Contact Us</a>
        </div>
        <div>
            <h3>Careers</h3>
            <a href="#">Culture and Values</a>
            <a href="#">Belonging at Starbucks</a>
            <a href="#">College Achievement Plan</a>
            <a href="#">Alumni Community</a>
            <a href="#">U.S. Careers</a>
            <a href="#">International Careers</a>
        </div>
        <div>
            <h3>Social Impact</h3>
            <a href="#">Communities</a>
            <a href="#">Starbucks Foundation</a>
            <a href="#">Sustainability</a>
            <a href="#">Environmental and Social Impact Reporting</a>
        </div>
        <div>
            <h3>For Business Partners</h3>
            <a href="#">Landlord Support Center</a>
            <a href="#">Suppliers</a>
            <a href="#">Corporate Gift Card Sales</a>
            <a href="#">Office and Foodservice Coffee</a>
        </div>
        <div>
            <h3>Order and Pick Up</h3>
            <a href="#">Order on the App</a>
            <a href="#">Order on the Web</a>
            <a href="#">Delivery</a>
            <a href="#">Order and Pick Up Options</a>
            <a href="#">Explore and Find Coffee for Home</a>
        </div>
    </div>

    <div class="social-icons">
        <a href="#" title="Spotify">&#127911;</a>
        <a href="#" title="Facebook">&#xf09a;</a>
        <a href="#" title="Pinterest">&#xf0d2;</a>
        <a href="#" title="Instagram">&#xf16d;</a>
        <a href="#" title="YouTube">&#xf167;</a>
        <a href="#" title="X">&#xf099;</a>
    </div>

    <div>
        <p><strong>Privacy Notice</strong></p>
        <p><strong>Consumer Health Privacy Notice</strong></p>
        <p><strong>Terms of Use</strong></p>
        <p><strong>Do Not Share My Personal Information</strong></p>
        <p><strong>CA Supply Chain Act</strong></p>
        <p><strong>Accessibility</strong></p>
        <p><strong>Cookie Preferences</strong></p>
    </div>

    <div class="copyright">&copy; 2025 Starbucks Coffee Company. All rights reserved.</div>
</footer>

</body>
</html>
