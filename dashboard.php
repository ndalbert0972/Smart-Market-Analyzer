<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.html");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard | Smart Market Analyzer</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header>
    <h1>Smart Market Analyzer</h1>
    <p>Welcome, <?php echo htmlspecialchars($_SESSION['user']); ?></p>
  </header>

  <main>
    <div class="intro-box">
      <h2>Check Best Market</h2>
      <p>Enter a product, quantity, and your transport cost to compare district profits.</p>

      <form action="profit_calculator.php" method="POST" class="form-box">
        <label for="product">Product</label><br>
        <input type="text" id="product" name="product" placeholder="Example: Wheat" required><br>

        <label for="quantity">Quantity (kg)</label><br>
        <input type="number" id="quantity" name="quantity" min="1" step="0.01" required><br>

        <label for="transport">Transport cost per district</label><br>
        <input type="number" id="transport" name="transport" min="0" step="0.01" required><br>

        <input type="submit" value="Analyze Profit" class="btn"><br>
      </form>

      <a href="logout.php" class="btn">Logout</a>
    </div>
  </main>

  <footer>
    <p>&copy; 2026 Smart Market Analyzer</p>
  </footer>
</body>
</html>
