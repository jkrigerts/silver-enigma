<!DOCTYPE html>
<html lang="lv">
<head>
    <meta charset="UTF-8">
    <title>Atradumi</title>
    <style>
        /* DejaVu Sans comes with Dompdf and has all Latvian letters. */
        body { font-family: "DejaVu Sans", sans-serif; font-size: 10pt; color: #17211e; }
        h1 { font-size: 16pt; margin: 0 0 4pt; }
        p { margin: 0 0 12pt; color: #5b6b66; }
        table { width: 100%; border-collapse: collapse; }
        th, td { text-align: left; padding: 4pt 6pt; border-bottom: 0.5pt solid #d5dedb; vertical-align: top; }
        th { font-size: 8pt; text-transform: uppercase; color: #5b6b66; }
    </style>
</head>
<body>
    <h1>Atrastās mantas</h1>
    <p>Ja atpazīsti savu mantu, vērsies skolas lietvedībā. Saraksts izdrukāts {{ now()->format('d.m.Y') }}.</p>

    <table>
        <thead>
            <tr><th>Priekšmets</th><th>Kategorija</th><th>Atrašanas vieta</th><th>Datums</th></tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
                <tr>
                    <td>{{ $item->title }}</td>
                    <td>{{ $item->categoryName() }}</td>
                    <td>{{ $item->location }}</td>
                    <td>{{ $item->found_on->format('d.m.Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
