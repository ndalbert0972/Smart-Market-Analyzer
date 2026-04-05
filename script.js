const commodity = document.getElementById("product").value;

fetch(`http://127.0.0.1:5000/get_prices?commodity=${commodity}`)
  .then(res => res.json())
  .then(data => {
    console.log(data);
    // You can now use this live data to calculate profits
    // and show in table/chart same as before.
  });
