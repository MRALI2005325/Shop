<!DOCTYPE html>
<html>
<head>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
<style>
body {
  font-family: "Lato", sans-serif;
  background-image: url("sky.png");
  background-size: 1550px 1050px;
  background-attachment: fixed;
}

/* Fixed sidenav, full height */
.sidenav {
  height: 100%;
  width: 200px;
  position: fixed;
  z-index: 1;
  top: 0;
  left: 0;
  background-color: #01667f;
  overflow-x: hidden;
  padding-top: 20px;
}

/* Style the sidenav links and the dropdown button */
.sidenav a, .dropdown-btn {
  padding: 6px 8px 6px 16px;
  text-decoration: none;
  font-size: 20px;
  color: #41ef0c;
  display: block;
  border: none;
  background: none;
  width: 100%;
  text-align: left;
  cursor: pointer;
  outline: none;
}

/* On mouse-over */
.sidenav a:hover, .dropdown-btn:hover {
  color: #f1f1f1;
}

/* Main content */
.main {
  margin-left: 200px; /* Same as the width of the sidenav */
  font-size: 20px; /* Increased text to enable scrolling */
  padding: 0px 10px;
}

/* Add an active class to the active dropdown button */
.active {
  background-color: green;
  color: white;
}

/* Dropdown container (hidden by default). Optional: add a lighter background color and some left padding to change the design of the dropdown content */
.dropdown-container {
  display: none;
  background-color: #01667f;
  padding-left: 8px;
}

/* Optional: Style the caret down icon */
.fa-caret-down {
  float: right;
  padding-right: 8px;
}

/* Some media queries for responsiveness */
@media screen and (max-height: 450px) {
  .sidenav {padding-top: 15px;}
  .sidenav a {font-size: 18px;}
}
/* Dashboard styles */
.dashboard-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  padding: 24px 20px;
}
.dashboard-title {
  color: #222;
  font-size: 28px;
  font-weight: 700;
}
.dashboard-subtitle { color: #666; font-size: 14px; }
.cards { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 18px; padding: 0 16px 24px 16px; }
.card { background: linear-gradient(180deg, #ffffff, #f8f9fb); border-radius: 10px; padding: 18px; box-shadow: 0 6px 18px rgba(13,26,38,0.06); display:flex; align-items:center; gap:12px; }
.card .icon { background: #eef6ff; color:#096dd9; width:48px; height:48px; display:flex; align-items:center; justify-content:center; border-radius:10px; font-size:20px; }
.card .meta { flex:1 }
.card .meta .value { font-size:20px; font-weight:700; color:#111 }
.card .meta .label { font-size:12px; color:#777 }
.panel { background:#fff; padding:18px; border-radius:10px; box-shadow: 0 6px 18px rgba(13,26,38,0.04); margin: 0 16px 24px 16px; }
.recent-table { width:100%; border-collapse:collapse; }
.recent-table th, .recent-table td { text-align:left; padding:10px 8px; border-bottom:1px solid #eee; font-size:14px; }

@media screen and (max-width: 600px) {
  .dashboard-header { padding: 12px 10px }
  .main { font-size: 16px }
}
</style>
</head>
<body>

<div class="sidenav">
  <h1 style="color: white; text-align: center;">SHOP</h1>
  <a href="dashboard.php">Dhashboard</a>
  <a href="customer.php">Customer</a>
  <a href="product.php">Product</a>
  <button class="dropdown-btn">Report 
    <i class="fa fa-caret-down"></i>
  </button>
  <div class="dropdown-container">
    <a href="Custome_Report.php">Customer</a>
    <a href="Product_report.php">Product</a>
  </div>
  <a href="login.php">Logout</a>
</div>

<!-- Main dashboard content (keeps sidenav and links unchanged) -->
<div class="main">
  <div class="dashboard-header">
    <div>
      <div class="dashboard-title">Welcome to Dashboard</div>
      <div class="dashboard-subtitle">Quick overview of your site statistics</div>
    </div>
    <div style="text-align:right; color:#444; font-size:14px;">Hello, Admin</div>
  </div>

  <div class="cards">
    <div class="card">
      <div class="icon"><i class="fa fa-tag"></i></div>
<div class="meta">
  <div class="value">
    <?php
    $conn = mysqli_connect("localhost","root","","dukaan-db");

    $P = "SELECT COUNT(Id) AS total FROM Product";
    $result = mysqli_query($conn, $P);

    $row = mysqli_fetch_assoc($result);
    echo $row['total'];

    mysqli_close($conn);
    ?>
  </div>
  <div class="label">Product</div>
</div>
    </div>
    <div class="card">
      <div class="icon"><i class="fa fa-users"></i></div>
<div class="meta">
  <div class="value">
    <?php
    $conn = mysqli_connect("localhost","root","","dukaan-db");

    $P = "SELECT COUNT(Id) AS total FROM customer";
    $result = mysqli_query($conn, $P);

    $row = mysqli_fetch_assoc($result);
    echo $row['total'];

    mysqli_close($conn);
    ?>
  </div>
  <div class="label">Customer</div>
</div>
    </div>
    <div class="card">
      <div class="icon"><i class="fa fa-line-chart"></i></div>
      <div class="meta"><div class="value">+8.4%</div><div class="label">Monthly Growth</div></div>
    </div>
  </div>

  <div class="panel">
    <h3 style="margin:0 0 12px 0; font-size:18px;">Recent Activity</h3>
    <table class="recent-table">
      <thead>
        <tr><th>Time</th><th>Event</th><th>Reason</th></tr>
      </thead>
      <tbody>
        <tr><td>09:12</td><td>New product registered</td><td>Baasta</td></tr>
        <tr><td>08:47</td><td>New customr registered</td><td>Zakariye abdullahi Ahmed</td></tr>
        <tr><td>Yesterday</td><td>High growth</td><td>$800</td></tr>
      </tbody>
    </table>
  </div>
</div>

<script>
/* Loop through all dropdown buttons to toggle between hiding and showing its dropdown content - This allows the user to have multiple dropdowns without any conflict */
var dropdown = document.getElementsByClassName("dropdown-btn");
var i;

for (i = 0; i < dropdown.length; i++) {
  dropdown[i].addEventListener("click", function() {
    this.classList.toggle("active");
    var dropdownContent = this.nextElementSibling;
    if (dropdownContent.style.display === "block") {
      dropdownContent.style.display = "none";
    } else {
      dropdownContent.style.display = "block";
    }
  });
}
</script>

</body>
</html> 
