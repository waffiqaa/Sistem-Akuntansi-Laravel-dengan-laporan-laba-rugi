<x-filament-panels::page>

<div class="overflow-x-auto">

    <table style="width:100%; border-collapse:collapse;">

        <thead>
            <tr>
                <th style="border:1px solid white; padding:12px;">
                    Keterangan
                </th>

                <th style="border:1px solid white; padding:12px;">
                    Jumlah
                </th>
            </tr>
        </thead>

        <tbody>

            <tr>
                <td style="border:1px solid white; padding:12px;">
                    Total Pendapatan
                </td>

                <td style="border:1px solid white; padding:12px;">
                    Rp {{ number_format($this->pendapatan,0,',','.') }}
                </td>
            </tr>

            <tr>
                <td style="border:1px solid white; padding:12px;">
                    Total Beban
                </td>

                <td style="border:1px solid white; padding:12px;">
                    Rp {{ number_format($this->beban,0,',','.') }}
                </td>
            </tr>

            <tr>
                <td style="border:1px solid white; padding:12px;">
                    <strong>LABA BERSIH</strong>
                </td>

                <td style="border:1px solid white; padding:12px;">
                    <strong>
                        Rp {{ number_format($this->labaBersih,0,',','.') }}
                    </strong>
                </td>
            </tr>

        </tbody>

    </table>

</div>

</x-filament-panels::page>