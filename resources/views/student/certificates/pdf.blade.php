<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sertifikat Kelulusan</title>
    <style>
        @page {
            size: A4 landscape;
            margin: 0;
        }
        body {
            margin:0; padding:0; font-family:"DejaVu Sans",sans-serif; color:#1f2937;
        }
        .certificate {
            width:100%;
            min-height:100%;
            border:5px solid #1e3a8a; /* border lebih tipis */
            padding:15px 20px; /* dikurangi agar muat */
            box-sizing:border-box;
        }
        .logos { position:absolute; top:15px; left:20px; }
        .logos img { height:45px; margin-right:10px; }

        .header { text-align:center; margin-top:10px; margin-bottom:10px; }
        .header h1 { font-size:28px; letter-spacing:2px; margin-bottom:5px; }
        .subtitle { font-size:13px; }

        .content { text-align:center; margin-top:15px; }
        .name { font-size:22px; font-weight:bold; margin:8px 0; text-transform:uppercase; }
        .description { font-size:13px; line-height:1.4; margin:0 auto 8px; width:80%; }
        .quiz { font-size:15px; font-weight:bold; margin:6px 0; }
        .score { font-size:15px; margin-top:5px; color:#166534; font-weight:bold; }

        /* SIGNATURE DI CONTENT */
        .signature-section { margin-top:20px; width:100%; display:flex; justify-content:space-between; }
        .signature { text-align:center; width:48%; }
        .signature img { height:45px; margin-bottom:2px; }
        .signature-name { font-weight:bold; font-size:11px; margin-top:2px; }

        /* FOOTER HANYA DATE */
        .footer { text-align:center; font-size:11px; margin-top:15px; }
    </style>
</head>
<body>
<div class="certificate">

    <!-- LOGO -->
    <div class="logos">
        <img src="{{ storage_path('app/public/certificates/undana.png') }}" alt="Undana">
        <img src="{{ storage_path('app/public/certificates/skillcampus.png') }}" alt="SkillCampus">
    </div>

    <!-- HEADER -->
    <div class="header">
        <h1>SERTIFIKAT KELULUSAN</h1>
        <div class="subtitle">Diberikan kepada</div>
    </div>

    <!-- CONTENT + SIGNATURE -->
    <div class="content">
        <div class="name">{{ $user->full_name }}</div>

        <div class="description">
            Sebagai <strong>mahasiswa</strong> yang telah menyelesaikan pembelajaran
            pada kursus <strong>{{ $courseName }}</strong>,
            modul <strong>{{ $moduleName }}</strong>,
            dan lulus evaluasi
        </div>

        <div class="quiz">Kursus : <br><strong>{{ $quiz->module->course->title }}</strong></div>
        <div class="quiz">Modul : <br><strong>{{ $quiz->module->title }}</strong></div>

        <div class="description">dan dinyatakan <strong>LULUS</strong> pada evaluasi pembelajaran:</div>
        <div class="quiz">"{{ $quiz->title }}"</div>
        <div class="score">Dengan nilai : {{ $bestScore }}</div>

        <!-- SIGNATURE DI CONTENT -->
        <div class="signature-section" style="width:100%; margin-top:20px; text-align:center;">
            <div class="signature" style="display:inline-block; width:48%; text-align:center;">
                <img src="{{ storage_path('app/public/certificates/admin-sign.jpeg') }}" alt="Admin" style="height:45px; margin-bottom:2px;">
                <div class="signature-name" style="font-weight:bold; font-size:11px;">{{ $adminName }}</div>
                <div class="signature-name" style="font-weight:bold; font-size:11px;">Admin SkillCampus</div>
            </div>

            <div class="signature" style="display:inline-block; width:48%; text-align:center;">
                <img src="{{ storage_path('app/public/certificates/tutor-sign.png') }}" alt="Tutor" style="height:45px; margin-bottom:2px;">
                <div class="signature-name" style="font-weight:bold; font-size:11px;">{{ $tutorName }}</div>
                <div class="signature-name" style="font-weight:bold; font-size:11px;">Tutor SkillCampus</div>
            </div>
        </div>

    </div>

    <!-- FOOTER: HANYA UNTUK DATE -->
    <div class="footer">Diterbitkan pada {{ now()->translatedFormat('d F Y') }}</div>

</div>
</body>
</html>
