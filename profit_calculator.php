<?php
session_start();
require_once 'database.php';

if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: dashboard.php");
    exit();
}

$product = trim($_POST['product'] ?? '');
$quantity = (float) ($_POST['quantity'] ?? 0);
$transport = (float) ($_POST['transport'] ?? 0);

if ($product === '' || $quantity <= 0 || $transport < 0) {
    header("Location: dashboard.php?error=invalid");
    exit();
}

$stmt = $conn->prepare("SELECT district, product, price_per_kg FROM market_prices WHERE product = ? ORDER BY price_per_kg DESC");
$stmt->bind_param("s", $product);
$stmt->execute();
$result = $stmt->get_result();

$rows = [];
$bestMarket = null;

while ($row = $result->fetch_assoc()) {
    $marketPrice = (float) $row['price_per_kg'];
    $totalRevenue = $marketPrice * $quantity;
    $netProfit = $totalRevenue - $transport;

    $analysis = [
        'district' => $row['district'],
        'product' => $row['product'],
        'price_per_kg' => $marketPrice,
        'total_revenue' => $totalRevenue,
        'transport_cost' => $transport,
        'net_profit' => $netProfit,
    ];

    $rows[] = $analysis;

    if ($bestMarket === null || $analysis['net_profit'] > $bestMarket['net_profit']) {
        $bestMarket = $analysis;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Profit Report | Smart Market Analyzer</title>
  <link rel="stylesheet" href="style.css">
  <style>
    .results-box {
      background-color: white;
      width: min(900px, 90%);
      margin: 40px auto;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
      text-align: left;
    }

    .summary {
      margin-bottom: 25px;
      padding: 16px;
      border-radius: 14px;
      background: #effaf3;
      border: 1px solid #c7e8d1;
    }

    .error-box {
      margin-bottom: 25px;
      padding: 16px;
      border-radius: 14px;
      background: #fff3f3;
      border: 1px solid #efc5c5;
      color: #8a1f1f;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      margin: 20px 0;
      background: white;
    }

    th, td {
      border: 1px solid #d8d8d8;
      padding: 12px;
      text-align: center;
    }

    th {
      background-color: #2e8b57;
      color: white;
    }
  </style>
</head>
<body>
  <header>
    <h1>Smart Market Analyzer</h1>
    <p>Profit Report for <?php echo htmlspecialchars($_SESSION['user']); ?></p>
  </header>

  <main>
    <div class="results-box">
      <h2>Market Analysis</h2>

      <?php if (empty($rows)): ?>
        <div class="error-box">
          No market prices were found for <strong><?php echo htmlspecialchars($product); ?></strong>.
          Add matching rows to the <code>market_prices</code> table and try again.
        </div>
      <?php else: ?>
        <div class="summary">
          <strong>Best district:</strong> <?php echo htmlspecialchars($bestMarket['district']); ?><br>
          <strong>Product:</strong> <?php echo htmlspecialchars($product); ?><br>
          <strong>Quantity:</strong> <?php echo number_format($quantity, 2); ?> kg<br>
          <strong>Estimated net profit:</strong> Rs. <?php echo number_format($bestMarket['net_profit'], 2); ?>
        </div>

        <table>
          <thead>
            <tr>
              <th>District</th>
              <th>Price per kg</th>
              <th>Total Revenue</th>
              <th>Transport Cost</th>
              <th>Net Profit</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $row): ?>
              <tr>
                <td><?php echo htmlspecialchars($row['district']); ?></td>
                <td>Rs. <?php echo number_format($row['price_per_kg'], 2); ?></td>
                <td>Rs. <?php echo number_format($row['total_revenue'], 2); ?></td>
                <td>Rs. <?php echo number_format($row['transport_cost'], 2); ?></td>
                <td>Rs. <?php echo number_format($row['net_profit'], 2); ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      <?php endif; ?>

      <a href="dashboard.php" class="btn">Back to Dashboard</a>
      <a href="logout.php" class="btn">Logout</a>
    </div>
  </main>
</body>
</html>
