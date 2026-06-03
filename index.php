<!DOCTYPE html>
<html lang="fa" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>رستوران طعم‌های ناب صالحی 👩👩 | تجربه‌ای فراموش‌نشدنی</title>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet" type="text/css" />
    <style>
        :root {
            --bg-cream: #fdfbf7; /* کرم خیلی روشن */
            --primary-orange: #d17b30; /* نارنجی آجری */
            --primary-orange-dark: #d4651b; /* نارنجی تیره‌تر */
            --accent-green: #27ae60; /* سبز تیره */
            --text-dark: #2c3e50; /* خاکستری تیره */
            --text-muted: #7f8c8d; /* خاکستری متوسط */
            --shadow: 0 4px 20px rgba(230, 126, 34, 0.15);
        }

        body {
            font-family: 'Vazirmatn', sans-serif;
            margin: 0;
            padding: 0;
            background-color: var(--bg-cream);
            color: var(--text-dark);
            /* الگوی تکرار شونده محو در پس‌زمینه */
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100" height="100" viewBox="0 0 100 100"><text x="10" y="50" font-size="40" fill="%23e67e22" opacity="0.05">🍽️</text><text x="70" y="50" font-size="40" fill="%2327ae60" opacity="0.05">🌿</text></svg>');
            background-repeat: repeat;
            background-size: 100px;
        }

        /* هدر شیشه‌ای */
        header {
            background-color: rgba(253, 251, 247, 0.95);
            padding: 15px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(5px);
            border-bottom: 2px solid var(--primary-orange);
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
            color: var(--primary-orange);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        nav ul {
            list-style: none;
            margin: 0;
            padding: 0;
            display: flex;
            gap: 25px;
        }

        nav a {
            text-decoration: none;
            color: var(--text-dark);
            font-size: 15px;
            font-weight: 500;
            transition: color 0.3s;
            position: relative;
        }

        nav a:hover {
            color: var(--primary-orange);
        }

        nav a::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            right: 0;
            background-color: var(--primary-orange);
            transition: width 0.3s;
        }

        nav a:hover::after {
            width: 100%;
        }

        /* بخش هیرو (Hero) */
        .hero {
            background: linear-gradient(135deg, #fdfbf7 0%, #fff5e6 100%);
            padding: 100px 20px;
            text-align: center;
            position: relative;
            overflow: hidden;
            border-bottom: 1px solid rgba(230, 126, 34, 0.2);
        }

        .hero::before {
            content: "🍽️";
            position: absolute;
            font-size: 150px;
            opacity: 0.05;
            top: 20px;
            left: 20px;
            animation: float 4s ease-in-out infinite;
        }

        .hero::after {
            content: "🌿";
            position: absolute;
            font-size: 120px;
            opacity: 0.05;
            bottom: 20px;
            right: 20px;
            animation: float 5s ease-in-out infinite reverse;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-15px); }
        }

        .hero h1 {
            font-size: 52px;
            color: var(--text-dark);
            margin-bottom: 20px;
            font-weight: 800;
            text-shadow: 2px 2px 0px #fff;
        }

.hero h1 span {
            color: var(--primary-orange);
        }

        .hero p {
            font-size: 20px;
            color: var(--text-muted);
            margin-bottom: 40px;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.8;
        }

        .btn-orange {
            background-color: var(--primary-orange);
            color: #fff;
            padding: 16px 50px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: bold;
            font-size: 18px;
            box-shadow: 0 6px 20px rgba(230, 126, 34, 0.3);
            transition: transform 0.3s, box-shadow 0.3s, background-color 0.3s;
            display: inline-block;
        }

        .btn-orange:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 30px rgba(230, 126, 34, 0.5);
            background-color: var(--primary-orange-dark);
        }

        /* بخش منو */
        .container {
            max-width: 1100px;
            margin: 80px auto;
            padding: 0 20px;
        }

        .section-title {
            text-align: center;
            font-size: 32px;
            color: var(--text-dark);
            margin-bottom: 50px;
            position: relative;
            font-weight: bold;
        }

        .section-title::after {
            content: "🍽️";
            display: block;
            font-size: 24px;
            margin-top: 10px;
            animation: float 3s ease-in-out infinite;
        }

        .menu-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 35px;
        }

        .menu-card {
            background-color: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--shadow);
            transition: transform 0.3s, box-shadow 0.3s;
            text-align: center;
            border: 2px solid #fff;
            position: relative;
        }

        .menu-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(230, 126, 34, 0.2);
            border-color: var(--primary-orange);
        }

        .menu-img {
            width: 100%;
            height: 220px;
            background-color: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-orange);
            font-size: 60px;
            position: relative;
            overflow: hidden;
        }

        .menu-img::after {
            content: "🍽";
            font-size: 120px;
            opacity: 0.2;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-60%, -50%);
        }

        .menu-info {
            padding: 25px;
        }

        .menu-title {
            font-size: 20px;
            color: var(--text-dark);
            margin-bottom: 10px;
            font-weight: bold;
            line-height: 1.4;
        }

        .menu-desc {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 15px;
            line-height: 1.6;
        }

        .menu-price {
            font-size: 18px;
            color: var(--primary-orange);
            font-weight: bold;
            background-color: #fff5e6;
            padding: 5px 15px;
            border-radius: 20px;
            display: inline-block;
            margin-bottom: 15px;
        }

        .btn-order {
            background-color: var(--accent-green);
            color: #fff;
            padding: 10px 30px;
            border-radius: 25px;
            text-decoration: none;
            font-weight: bold;
            font-size: 14px;
            transition: background-color 0.3s;
            display: inline-block;
        }

        .btn-order:hover {
            background-color: #219150;
        }

footer {
            text-align: center;
            padding: 50px 20px;
            background-color: #fff;
            color: var(--text-muted);
            font-size: 15px;
            margin-top: 80px;
            border-top: 2px solid var(--primary-orange);
        }

        footer::before {
            content: "🍽️";
            display: block;
            font-size: 40px;
            margin-bottom: 15px;
            color: var(--primary-orange);
        }
    </style>
</head>
<body>
    <header>
        <div class="logo"> صالحی🍽️ طعم‌های ناب</div>
        <nav>
            <ul>
                <li><a href="#">خانه</a></li>
                <li><a href="#">منو</a></li>
                <li><a href="#">رزرو میز</a></li>
                <li><a href="#">درباره ما</a></li>
                <li><a href="#">تماس</a></li>
            </ul>
        </nav>
    </header>

    <section class="hero">
        <h1>طعم‌های ناب، <span>یادگاری از گذشته</span></h1>
        <p>به رستوران ما خوش آمدید. جایی که هر غذا یک داستان و هر لقمه یک خاطره است. با مواد اولیه تازه و طعم‌های اصیل، تجربه‌ای فراموش‌نشدنی برای شما آماده کرده‌ایم. 🍽️✨</p>
        <a href="#" class="btn-orange">رزرو میز همین حالا 🍽️</a>
    </section>

    <div class="container">
        <h2 class="section-title">پیشنهادهای ویژه سرآشپز</h2>
        <div class="menu-grid">
            <div class="menu-card">
                <div class="menu-img">🍔</div>
                <div class="menu-info">
                    <div class="menu-title">همبرگر کلاسیک</div>
                    <div class="menu-desc">گوشت گوساله تازه، پنیر چدار، کاهو، گوجه و سس مخصوص سرآشپز.</div>
                    <div class="menu-price">۲۵۰,۰۰۰ تومان</div>
                    <a href="#" class="btn-order">سفارش دهید</a>
                </div>
            </div>
            <div class="menu-card">
                <div class="menu-img">🍕</div>
                <div class="menu-info">
                    <div class="menu-title">پیتزا ایتالیایی</div>
                    <div class="menu-desc">خمیر نازک، سس گوجه فرنگی تازه، پنیر موزارلا، قارچ و ریحان.</div>
                    <div class="menu-price">۲۸۰,۰۰۰ تومان</div>
                    <a href="#" class="btn-order">سفارش دهید</a>
                </div>
            </div>
            <div class="menu-card">
                <div class="menu-img">🍝</div>
                <div class="menu-info">
                    <div class="menu-title">پاستا آلفردو</div>
                    <div class="menu-desc">پاستا فرشی، سس آلفردو غلیظ، مرغ گریل شده و پنیر پارمزان.</div>
                    <div class="menu-price">۲۲۰,۰۰۰ تومان</div>
                    <a href="#" class="btn-order">سفارش دهید</a>
                </div>
               
            </div>
            <div class="menu-card">
                <div class="menu-img">🥗</div>
                <div class="menu-info">
                    <div class="menu-title">سالاد سزار</div>
                    <div class="menu-desc">کاهو تازه، مرغ گریل شده، نان تست، پنیر پارمزان و سس سزار.</div>
                    <div class="menu-price">۱۸۰,۰۰۰ تومان</div>
                    <a href="#" class="btn-order">سفارش دهید</a>
                </div>
                </div>
                 <div class="menu-card">
                <div class="menu-img">🍟🥠</div>
                <div class="menu-info">
                    <div class="menu-title">مرغ و سیب زمینی سوخاری</div>
                    <div class="menu-desc"> فست فود فرشی، سس آلفردو غلیظ، مرغ گریل شده و سیب زمینی و پنیر پارمزان.</div>
                    <div class="menu-price">۸۸۰,۰۰۰ تومان</div>
                    <a href="#" class="btn-order">سفارش دهید</a>
                </div>
               </div>
                  <div class="menu-card">
                <div class="menu-img">🥗🥙</div>
                <div class="menu-info">
                    <div class="menu-title">غدا های رژیمی</div>
                    <div class="menu-desc">انواع سبزیجات  مقوی برای سلامت بدن (کرفس،کلم،اسفناج،..)</div>
                    <div class="menu-price">۸۲۰,۰۰۰ تومان</div>
                    <a href="#" class="btn-order">سفارش دهید</a>
                </div>
               </div>
        </div>
    </div>

    <footer>
        <p>© ۱۴۰۳ رستوران طعم‌های ناب. تمامی حقوق محفوظ است.</p>
        <p>طراحی شده با عشق به غذا و مهمانان ❤️🍽️✨</p>
    </footer>
</body>
</html>