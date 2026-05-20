<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>

    <style>
        @page {
            margin: 20mm;
        }

        body {
            font-family: Arial, sans-serif;
            font-size: 11pt;
            line-height: 1.5;
            color: #111827;
        }

        h1 {
            font-size: 20pt;
            margin: 0 0 12px;
        }

        h2 {
            font-size: 16pt;
            margin: 16px 0 10px;
        }

        h3 {
            font-size: 13pt;
            margin: 14px 0 8px;
        }

        p {
            margin: 0 0 8px;
        }

        ul,
        ol {
            margin: 6px 0 8px 24px;
            padding-left: 16px;
        }

        li {
            margin-bottom: 4px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin: 12px 0;
            table-layout: fixed;
        }

        th,
        td {
            border: 1px solid #555;
            padding: 6px;
            vertical-align: top;
            word-wrap: break-word;
        }

        th {
            background: #f3f4f6;
            font-weight: bold;
        }

        strong {
            font-weight: bold;
        }

        em {
            font-style: italic;
        }

        u {
            text-decoration: underline;
        }

        .page-break,
        div[data-page-break] {
            display: block;
            height: 0;
            margin: 0;
            padding: 0;
            border: 0;
            page-break-after: always;
            break-after: page;
        }

        .page-break span,
        div[data-page-break] span {
            display: none;
        }
    </style>
</head>

<body>
    {!! $content !!}
</body>

</html>
