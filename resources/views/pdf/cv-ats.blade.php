<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>CV ATS - {{ $cvData['full_name'] }}</title>
    <style>
        @page {
            margin: 18mm 18mm 18mm 18mm;
        }
        body {
            font-family: "DejaVu Sans", Helvetica, Arial, sans-serif;
            font-size: 10.5pt;
            line-height: 1.45;
            color: #0F172A;
            margin: 0;
            padding: 0;
        }
        .header {
            border-bottom: 1.5pt solid #0F172A;
            padding-bottom: 8pt;
            margin-bottom: 12pt;
        }
        h1 {
            font-size: 18pt;
            font-weight: 700;
            margin: 0 0 3pt 0;
            color: #0F172A;
        }
        .headline {
            font-size: 11pt;
            font-weight: 600;
            color: #1E293B;
            margin: 0 0 4pt 0;
        }
        .contact {
            font-size: 9.5pt;
            color: #334155;
            margin: 0;
        }
        .section {
            margin-bottom: 11pt;
        }
        h2 {
            font-size: 10.5pt;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.4pt;
            border-bottom: 0.75pt solid #CBD5E1;
            padding-bottom: 2.5pt;
            margin: 0 0 6pt 0;
            color: #0F172A;
        }
        p {
            margin: 0 0 5pt 0;
        }
        .item {
            margin-bottom: 7pt;
        }
        .item-title {
            font-weight: 700;
            font-size: 10.5pt;
            color: #0F172A;
        }
        .item-meta {
            font-size: 9.5pt;
            color: #475569;
            margin-bottom: 2.5pt;
        }
        ul {
            margin: 2pt 0 0 0;
            padding-left: 14pt;
        }
        li {
            margin-bottom: 2pt;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $cvData['full_name'] }}</h1>
        @if (! empty($cvData['headline']))
            <p class="headline">{{ $cvData['headline'] }}</p>
        @endif
        @php
            $contacts = array_filter([
                $cvData['phone'] ?? '',
                $cvData['email'] ?? '',
                $cvData['location'] ?? '',
            ]);
        @endphp
        @if ($contacts !== [])
            <p class="contact">{{ implode(' | ', $contacts) }}</p>
        @endif
    </div>

    @if (! empty($cvData['summary']))
        <div class="section">
            <h2>Ringkasan Profil</h2>
            <p>{{ $cvData['summary'] }}</p>
        </div>
    @endif

    @if (! empty($cvData['experiences']))
        <div class="section">
            <h2>Pengalaman Kerja</h2>
            @foreach ($cvData['experiences'] as $exp)
                <div class="item">
                    <div class="item-title">{{ $exp['role'] }}</div>
                    @php
                        $meta = array_filter([$exp['company'] ?? '', $exp['period'] ?? '']);
                    @endphp
                    @if ($meta !== [])
                        <div class="item-meta">{{ implode(' | ', $meta) }}</div>
                    @endif
                    @if (! empty($exp['highlights']))
                        <ul>
                            @foreach ($exp['highlights'] as $line)
                                <li>{{ $line }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if (! empty($cvData['education']))
        <div class="section">
            <h2>Pendidikan</h2>
            @foreach ($cvData['education'] as $edu)
                <div class="item">
                    <div class="item-title">{{ $edu['institution'] }}</div>
                    @php
                        $eduMeta = array_filter([$edu['degree'] ?? '', $edu['period'] ?? '']);
                    @endphp
                    @if ($eduMeta !== [])
                        <div class="item-meta">{{ implode(' | ', $eduMeta) }}</div>
                    @endif
                    @if (! empty($edu['details']))
                        <p>{{ $edu['details'] }}</p>
                    @endif
                </div>
            @endforeach
        </div>
    @endif

    @if (! empty($cvData['skills']))
        <div class="section">
            <h2>Keahlian</h2>
            <p>{{ implode(', ', $cvData['skills']) }}</p>
        </div>
    @endif

    @if (! empty($cvData['certifications']))
        <div class="section">
            <h2>Sertifikasi</h2>
            <ul>
                @foreach ($cvData['certifications'] as $cert)
                    <li>{{ $cert }}</li>
                @endforeach
            </ul>
        </div>
    @endif
</body>
</html>
