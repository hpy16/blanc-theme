<!DOCTYPE html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Blanc</title>
  <link rel="stylesheet" href="<?php echo get_stylesheet_uri(); ?>">
  <style>
    :root {
      --hero-image: url('<?php echo get_template_directory_uri(); ?>/hero.jpg');
    }
  </style>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400&family=Noto+Serif+JP:wght@300;400&display=swap" rel="stylesheet">
  <?php wp_head(); ?>
</head>
<body>

  <header>
    <p class="logo">Blanc</p>
    <nav>
      <a href="#">Home</a>
      <a href="#">Menu</a>
      <a href="#">Access</a>
    </nav>
  </header>

  <section class="hero">
    <div class="hero-content">
      <h2>あなたらしい美しさを、<br>ていねいに。</h2>
      <a href="#" class="btn">ご予約はこちら</a>
    </div>
  </section>

  <section class="concept">
    <h2 class="section-title">Concept</h2>
    <p>素材にこだわり、髪と肌にやさしい施術を。<br>日常の忙しさを忘れ、ゆったりとした時間をお過ごしください。</p>
  </section>

  <section class="menu">
    <h2 class="section-title">Menu</h2>
    <div class="menu-grid">
      <div class="menu-card">
        <h3>カット</h3>
        <p>スタイルに合わせた丁寧なカット</p>
        <span class="price">¥5,500〜</span>
      </div>
      <div class="menu-card">
        <h3>カラー</h3>
        <p>スタイルに合わせた丁寧なカラー</p>
        <span class="price">¥8,800〜</span>
      </div>
      <div class="menu-card">
        <h3>トリートメント</h3>
        <p>スタイルに合わせた丁寧なトリートメント</p>
        <span class="price">¥3,200〜</span>
      </div>
    </div>
  </section>

  <section class="access">
    <h2 class="section-title">Access</h2>
    <div class="access-inner">
      <div class="access-map">
        <iframe
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3241.747985609!2d139.6979!3d35.6580!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMzXCsDM5JzI4LjgiTiAxMznCsDQxJzUyLjQiRQ!5e0!3m2!1sja!2sjp!4v1600000000000"
          width="100%"
          height="300"
          style="border:0;"
          allowfullscreen=""
          loading="lazy">
        </iframe>
      </div>
      <div class="access-info">
        <p>東京都渋谷区〇〇1-2-3</p>
        <p>営業時間 10:00〜20:00</p>
        <p>定休日 毎週火曜日</p>
      </div>
    </div>
  </section>

  <footer>
    <p>&copy; 2026 Blanc</p>
  </footer>

<?php wp_footer(); ?>
</body>
</html>