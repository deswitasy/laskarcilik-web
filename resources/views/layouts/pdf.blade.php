<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'PDF')</title>

    <style>
        @page {
            margin: 25px 30px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 12px;
            color: #333;
            line-height: 1.7;
        }

        .page-break {
        page-break-before: always;
    }
        .container {
            width: 100%;
        }

        /* ================= HEADER ================= */
        .header {
            background: #C44569;
            color: #fff;
            padding: 14px 20px;
            text-align: center;
            border-radius: 6px;
            margin-bottom: 18px;
        }

        .header h1 {
            font-size: 20px;
            margin-bottom: 4px;
        }

        .header p {
            font-size: 13px;
        }

        /* ================= INFO SISWA ================= */
        .info-section {
            background: #fff;
            border: 1px solid #ddd;
            padding: 12px 16px;
            margin-bottom: 20px;
            border-radius: 6px;
        }

        .info-row {
            display: inline-block;
            width: 48%;
            padding: 6px 0;
            font-size: 11.5px;
            vertical-align: top;
        }

        .info-row strong {
            display: inline-block;
            width: 120px;
            color: #C44569;
        }

        .badge {
            display: inline-block;
            background: #667EEA;
            color: #fff;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 10px;
            font-weight: bold;
        }

        /* ================= SECTION TITLE ================= */
        .section-title {
            background: #44A08D;
            color: #fff;
            padding: 8px 14px;
            margin: 25px 0 12px 0;
            border-radius: 5px;
            font-size: 13px;
            font-weight: bold;
        }

        /* ================= TABLE ================= */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table th {
            padding: 8px;
            font-size: 11px;
            background: #667EEA;
            color: #fff;
            border: 1px solid #667EEA;
            text-align: left;
        }

        table td {
            padding: 10px;
            font-size: 11.5px;
            border: 1px solid #ddd;
            vertical-align: top;
        }

        table tbody tr:nth-child(even) {
            background: #F7F9FF;
        }

        .deskripsi-cell {
            line-height: 1.8;
            text-align: justify;
        }

        /* ================= LAMPIRAN FOTO ================= */
        .lampiran-wrapper {
        page-break-inside: avoid;
        text-align: center;
        margin-top: 20px;
    }

    .lampiran-title {
        font-size: 14px;
        font-weight: bold;
        margin-bottom: 12px;
        padding-bottom: 6px;
        border-bottom: 2px solid #4CAF50;
        color: #2E7D32;
    }

    .foto-frame {
        border: 1px solid #ccc;
        padding: 12px;
        display: inline-block;
        background: #fff;
    }

    .foto-frame img {
        max-height: 480px;   /* KUNCI UTAMA */
        max-width: 100%;
        width: auto;
        height: auto;
        object-fit: contain;
        display: block;
        margin: 0 auto;
    }

    .foto-nama {
        margin-top: 8px;
        font-size: 10px;
        font-weight: bold;
    }

    .foto-keterangan {
        font-size: 10px;
        font-style: italic;
        color: #555;
        margin-top: 3px;
    }
        /* ================= SIGNATURE ================= */
        .signature {
            margin-top: 40px;
            width: 100%;
            display: table;
        }

        .signature-box {
            display: table-cell;
            width: 50%;
            text-align: center;
            font-size: 11px;
        }

        /* ================= FOOTER ================= */
        .footer {
            margin-top: 40px;
            padding-top: 10px;
            border-top: 1px solid #ccc;
            font-size: 10px;
            text-align: center;
            color: #666;
        }
    </style>
</head>
<body>

@yield('content')

</body>
</html>
