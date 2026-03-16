<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <style>
    body { font-family: 'Jost', Arial, sans-serif; background: #FBF4EF; margin: 0; padding: 0; }
    .wrap { max-width: 580px; margin: 40px auto; background: #FDFAF8; border: 1px solid #E2C8BA; border-radius: 8px; overflow: hidden; }
    .head { background: #F7EBE3; padding: 32px; border-bottom: 1px solid #E2C8BA; }
    .logo { font-size: 16px; font-weight: 500; color: #2E1A14; letter-spacing: .04em; }
    .body { padding: 32px; }
    h2 { font-family: Georgia, serif; font-size: 24px; font-weight: 300; color: #2E1A14; margin-bottom: 24px; }
    .row { margin-bottom: 16px; }
    .lbl { font-size: 10px; letter-spacing: .12em; text-transform: uppercase; color: #9C7B72; font-weight: 500; margin-bottom: 4px; }
    .val { font-size: 14px; color: #2E1A14; line-height: 1.6; }
    .saved { background: #EDD9CE; border-radius: 6px; padding: 12px 16px; margin-top: 16px; }
    .saved-lbl { font-size: 10px; letter-spacing: .1em; text-transform: uppercase; color: #A67C6E; margin-bottom: 8px; font-weight: 500; }
    .tag { display: inline-block; background: #C9A99A; color: white; border-radius: 12px; padding: 2px 10px; font-size: 11px; margin: 2px; }
    .foot { background: #2E1A14; padding: 20px 32px; text-align: center; }
    .foot p { font-size: 11px; color: rgba(247,235,227,.4); margin: 0; }
  </style>
</head>
<body>
  <div class="wrap">
    <div class="head">
      <div class="logo">Nové Interiors</div>
    </div>
    <div class="body">
      <h2>New Consultation Inquiry</h2>
      <div class="row">
        <div class="lbl">Name</div>
        <div class="val">{{ $data['name'] }}</div>
      </div>
      <div class="row">
        <div class="lbl">Email</div>
        <div class="val">{{ $data['email'] }}</div>
      </div>
      <div class="row">
        <div class="lbl">Message</div>
        <div class="val">{{ $data['message'] }}</div>
      </div>
      @if(!empty($data['saved_projects']))
      <div class="saved">
        <div class="saved-lbl">Saved Projects (Style References)</div>
        @foreach($data['saved_projects'] as $project)
          <span class="tag">{{ $project }}</span>
        @endforeach
      </div>
      @endif
    </div>
    <div class="foot">
      <p>© 2025 Nové Interiors · hello@noveinteriors.com</p>
    </div>
  </div>
</body>
</html>
