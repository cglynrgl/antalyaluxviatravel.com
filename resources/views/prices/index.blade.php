<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fiyatlar</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 24px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #e5e5e5; text-align: left; }
        th { background: #f7f7f7; }
        .meta { font-size: 12px; color: #666; margin-top: 12px; }
    </style>
</head>
<body>
    <h1>Fiyatlar</h1>
    <table>
        <thead>
        <tr>
            <th>Başlık</th>
            <th>EUR</th>
            <th>GBP</th>
            <th>TL</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($prices as $price)
            <tr data-eur="{{ $price->price_eur }}" data-gbp="{{ $price->price_gbp }}">
                <td>{{ $price->title }}</td>
                <td>€{{ number_format($price->price_eur, 2) }}</td>
                <td>£{{ number_format($price->price_gbp, 2) }}</td>
                <td class="tl-price">₺{{ number_format($price->price_eur * $rates['eur_try'], 2) }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
    <div class="meta">
        Kur kaynağı: <span id="rate-source">{{ $rates['source'] }}</span> | Güncelleme: <span id="rate-updated">{{ $rates['fetched_at'] }}</span>
    </div>

    <script>
        const formatTry = (value) => new Intl.NumberFormat('tr-TR', {
            style: 'currency',
            currency: 'TRY',
            maximumFractionDigits: 2,
        }).format(value);

        const updateTryPrices = (rates) => {
            document.querySelectorAll('tbody tr').forEach((row) => {
                const eur = parseFloat(row.dataset.eur);
                const tlCell = row.querySelector('.tl-price');
                const eurTry = eur * rates.eur_try;
                tlCell.textContent = formatTry(eurTry);
            });
            document.getElementById('rate-source').textContent = rates.source;
            document.getElementById('rate-updated').textContent = rates.fetched_at;
        };

        const fetchRates = async () => {
            const response = await fetch('/exchange-rates');
            if (!response.ok) {
                return;
            }
            const data = await response.json();
            updateTryPrices(data);
        };

        setInterval(fetchRates, 5 * 60 * 1000);
    </script>
</body>
</html>
