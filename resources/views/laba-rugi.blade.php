<!DOCTYPE html>
<html>
<head>
    <title>Laporan Laba Rugi</title>
</head>
<body>

    <h1>Laporan Laba Rugi</h1>

    <table border="1" cellpadding="10">
        <tr>
            <td>Total Pendapatan</td>
            <td>Rp {{ number_format($pendapatan, 0, ',', '.') }}</td>
        </tr>

        <tr>
            <td>Total Beban</td>
            <td>Rp {{ number_format($beban, 0, ',', '.') }}</td>
        </tr>

        <tr>
            <td><strong>Laba Bersih</strong></td>
            <td>
                <strong>
                    Rp {{ number_format($labaBersih, 0, ',', '.') }}
                </strong>
            </td>
        </tr>
    </table>

</body>
</html>