<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <style>
        body {
            font-family: Georgia, serif;
            background: #fdf8f7;
            margin: 0;
            padding: 0;
        }

        .wrap {
            max-width: 560px;
            margin: 32px auto;
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid #f0e4dc;
        }

        .head {
            background: #2E1A14;
            padding: 28px 32px;
        }

        .head h1 {
            margin: 0;
            color: rgba(247, 235, 227, .92);
            font-size: 22px;
            font-weight: 500;
            letter-spacing: -.01em;
        }

        .head p {
            margin: 4px 0 0;
            color: rgba(247, 235, 227, .45);
            font-size: 12px;
        }

        .body {
            padding: 28px 32px;
        }

        .row {
            margin-bottom: 20px;
        }

        .lbl {
            font-size: 10px;
            letter-spacing: .12em;
            text-transform: uppercase;
            color: #b09090;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .val {
            font-size: 14px;
            color: #2E1A14;
            line-height: 1.7;
        }

        .saved {
            background: #fff7f6;
            border: 1px solid #f0e0dd;
            border-radius: 8px;
            padding: 14px 16px;
            margin-top: 6px;
        }

        .saved-lbl {
            font-size: 10px;
            letter-spacing: .1em;
            text-transform: uppercase;
            color: #b09090;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .tag {
            display: inline-block;
            background: linear-gradient(135deg, #f0c9c7, #e7b7b6);
            border-radius: 999px;
            padding: 4px 12px;
            font-size: 12px;
            font-weight: 700;
            margin: 3px;
            color: #2E1A14;
        }

        .foot {
            background: #fdf8f7;
            border-top: 1px solid #f0e4dc;
            padding: 16px 32px;
            font-size: 11px;
            color: #b09090;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="wrap">
        <div class="head">
            <h1>New Inquiry — Nové Interiors</h1>
            <p>Submitted via noveinteriors.com</p>
        </div>
        <div class="body">
            <div class="row">
                <div class="lbl">Name</div>
                <div class="val">{{ $data['name'] }}</div>
            </div>
            <div class="row">
                <div class="lbl">Email</div>
                <div class="val"><a href="mailto:{{ $data['email'] }}" style="color:#8B4E3A;">{{ $data['email'] }}</a></div>
            </div>
            <div class="row">
                <div class="lbl">Message</div>
                <div class="val">{{ $data['message'] }}</div>
            </div>

            @php
            // Normalize saved_projects — handle both array and string safely
            $projects = $data['saved_projects'] ?? $data['saved_array'] ?? [];
            if (is_string($projects) && !empty($projects)) {
            $projects = array_values(array_filter(array_map('trim', explode(',', $projects))));
            }
            if (!is_array($projects)) $projects = [];
            @endphp

            @if(!empty($projects))
            <div class="saved">
                <div class="saved-lbl">Saved Projects (Style References)</div>
                @foreach($projects as $project)
                <span class="tag">{{ $project }}</span>
                @endforeach
            </div>
            @endif
        </div>
        <div class="foot">
            <p>© {{ date('Y') }} Nové Interiors · hello@noveinteriors.com</p>
        </div>
    </div>
</body>

</html>