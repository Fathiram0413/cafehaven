<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Menu Categories</title>

  <style>
    /* Basic page styling */
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background-color: #F5EBD6; /* Light beige background  */
    }

    /* Heading styling */
    h1 {
      text-align: center;
      font-weight: bold;
      color: #3e2723; /* Dark coffee color */
      padding: 20px;
      margin: 20px auto;
    } 

    /* Container to hold menu categories in a flexible layout */
    .container {
      display: flex;
      flex-wrap: wrap; /* Allows items to wrap on smaller screens */
      justify-content: center; /* Centers the categories */
      gap: 40px; /* Adds spacing between items */
      padding: 20px;
    }

    /* Individual category styling */
    .category {
      width: 250px;
      text-align: center;
      background-color: rgb(233, 221, 206); /* Soft beige box */
      padding: 10px;
      border-radius: 8px; /* Rounded corners */
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Subtle shadow for depth */
    }

    /* Image styling */
    .category img {
      width: 100%; /* Makes images fully responsive */
      height: auto;
      border-radius: 4px; /* Slight rounded edges */
      margin-bottom: 10px;
    }

    /* category Text styling */
    .category p {
      margin: 0;
      font-weight: bold;
      color: rgb(78, 54, 47); /* Dark brown text */
    }
  </style>
</head>

<body>
  <?php include 'nav.php'; //Include navigation bar
  ?>

  <!-- Page Heading -->
  <h1>Our Menu</h1>

  <!-- Menu Category Section -->
  <div class="container">
    
    <!-- Hot Beverages -->
    <div class="category">
      <a href="hot.php">
        <img src="cafe images/Hot beverages.jpg" alt="Hot Beverages">
      </a>
      <p>Hot Beverages</p>      
    </div>

    <!-- Cold Beverages -->
    <div class="category">
      <a href="coldbeverage.php">
        <img src="cafe images/ice beverages.jpg" alt="Cold Beverages">
      </a>
      <p>Cold Beverages</p>
    </div>

    <!-- Breakfast -->
    <div class="category">
      <a href="breakfast.php">
        <img src="cafe images/breakfast 2.jpg" alt="Breakfast">
      </a>
      <p>Breakfast</p>
    </div>

    <!-- Main Courses -->
    <div class="category">
      <a href="mains.php">
        <img src="cafe images/Main 2.jpg" alt="Mains">
      </a>
      <p>Mains Courses</p>
    </div>

    <!-- Snacks -->
    <div class="category">
      <a href="snaks.php">
        <img src="cafe images/snack.jpg" alt="Snacks">
      </a>
      <p>Snacks</p>
    </div>

    <!-- Bakery Items -->
    <div class="category">
      <a href="bekary.php">
        <img src="cafe images/bekery 2.jpg" alt="Bakery">
      </a>
      <p>Bakery Items</p>
    </div>

    <!-- Desserts -->
    <div class="category">
      <a href="dessert.php">
        <img src="cafe images/dessert2.jpg" alt="Dessert">
      </a>
      <p>Desserts</p>
    </div>

    <!-- Special Packages -->
    <div class="category">
      <a href="packages.php">
        <img src="cafe images/pancake.jpg" alt="Packages">
      </a>
      <p>Special Packages</p>
    </div>

  </div>

 
  <?php include 'footer.php'; //Include footer
  ?>

</body>
</html>