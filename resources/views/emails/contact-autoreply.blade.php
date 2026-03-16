<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <style>
    body { font-family: 'Jost', Arial, sans-serif; background: #FBF4EF; margin: 0; padding: 0; }
    .wrap { max-width: 580px; margin: 40px auto; background: #FDFAF8; border: 1px solid #E2C8BA; border-radius: 8px; overflow: hidden; }
    .head { background: #F7EBE3; padding: 40px 32px; text-align: center; border-bottom: 1px solid #E2C8BA; }
    .logo { font-size: 16px; font-weight: 500; color: #2E1A14; letter-spacing: .04em; margin-bottom: 6px; }
    .tagline { font-size: 11px; color: #9C7B72; letter-spacing: .08em; }
    .body { padding: 40px 32px; text-align: center; }
    .check { font-size: 36px; margin-bottom: 16px; }
    h2 { font-family: Georgia, serif; font-size: 26px; font-weight: 300; color: #2E1A14; margin-bottom: 12px; }
    p { font-size: 14px; color: #9C7B72; line-height: 1.75; margin-bottom: 12px; }
    .highlight { color: #2E1A14; font-weight: 500; }
    .divider { height: 1px; background: #E2C8BA; margin: 28px 0; }
    .small { font-size: 12px; color: #C9A99A; font-style: italic; font-family: Georgia, serif; }
    .foot { background: #2E1A14; padding: 20px 32px; text-align: center; }
    .foot p { font-size: 11px; color: rgba(247,235,227,.4); margin: 0; }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="head">
      <div class="logo">Nové Interiors</div>
      <div class="tagline">Thoughtful Design · Quiet Luxury</div>
    </div>
    <div class="body">
      <div class="check">✓</div>
      <h2>Thank you, {{ $data['name'] }}!</h2>
      <p>We've received your message and are so glad you reached out.</p>
      <p>
        <span class="highlight">Annette will be in touch within 24–48 hours</span><br>
        to discuss your project and how Nové Interiors can help bring your vision to life.
      </p>
      <div class="divider"></div>
      <p class="small">"This is more than design. It's the art of reclaiming space — within and around us."</p>
    </div>
    <div class="foot">
      <p>© 2025 Nové Interiors · hello@noveinteriors.com · New York, NY</p>
    </div>
  </div>
</body>
</html>
