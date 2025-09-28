<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Low Stock Alert</title>
</head>
<body>
    <h2>⚠️ Low Stock Alert</h2>
    <p>The item <strong>{{ $stock->item->name }}</strong> has low stock.</p>
    <p>
        Current Quantity: {{ $stock->quantity }} <br>
        Minimum Stock Level: {{ $stock->min_stock_level }}
    </p>
    <p>Please restock this item soon.</p>
</body>
</html>
