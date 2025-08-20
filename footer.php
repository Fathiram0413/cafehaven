<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cafe Haven</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <style>
    /* General Footer Styling */
    .footer {
      background-color: #3e2723;
      color: #F5EBD6;
      padding: 40px 20px;
      font-family: Arial, sans-serif;
      margin-top: 30px;
    }

    .footer-container {
      display: flex;
      justify-content: space-between; /* This is key for even spacing */
      flex-wrap: wrap;
      max-width: 1200px;
      margin: auto;
    }

    .footer-about, .footer-links, .footer-contact, .footer-social {
      flex: 1;
      margin: 20px; /* Adds some vertical margin */
      min-width: 250px;
    }

    .footer-about h4, .footer-links h4, .footer-contact h4, .footer-social h4 {
      font-size: 20px;
      margin-bottom: 15px;
    }

    .footer-links ul {
      list-style: none;
         
      padding: 0;
    }

    .footer-links li {
      margin-bottom: 8px;
    

    }

    .footer-links a {
      text-decoration: none;
      color: #F1E3D3;
      transition: color 0.3s;
    }

    .footer-links a:hover {
      color: #B87333;
    }

    



    .footer-contact p, .footer-social p {
      margin: 5px 0;
      
    }



    .footer-social a {
      color: #F5EBD6;
      font-size: 24px;
      margin-right: 10px;
      text-decoration: none;
      transition: transform 0.3s;
    }

    .footer-social a:hover {
      transform: scale(1.1);
      color: #B87333;
    }

    .footer-bottom {
      text-align: center;
      padding: 4px;
      background-color: #4A2C2A;
      font-size: 14px;
    }

    /* Mobile Responsiveness */
    @media (max-width: 768px) {
      .footer-container {
        flex-direction: column;
        align-items: center;
      }

      .footer-about, .footer-links, .footer-contact, .footer-social {
        text-align: center;
        margin-bottom: 20px; /* Add vertical space between sections on mobile */
      }
    }
  </style>
</head>
<body>

 

  <footer class="footer">
    <div class="footer-container">
      <div class="footer-about">
        <h4>About Us</h4>
        <p>We serve freshly brewed coffee and delicious pastries. Come visit us for a cozy experience!</p>
      </div>
      <div class="footer-links">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><a href="about.php">About Us</a></li>
          <li><a href="menu.php">Menu</a></li>
          <li><a href="event.php">Event </a></li>
          <li><a href="contact.php">Contact Us</a></li>
        </ul>
      </div>
      <div class="footer-contact">
        <h4>Contact Us</h4>
        <p>cafehaven532@gmail.com </a></p>
        <p> Cafe_haven</p>
        <p>011 456-7890</p>
        <p> 070 456-7890</p>
      </div>
      <div class="footer-social">
        <h4>Follow Us</h4>
        <p>
          <a href="#"><i class="fa fa-facebook"></i></a>
          <a href="#"><i class="fa fa-twitter"></i></a>
          <a href="#"><i class="fa fa-instagram"></i></a>
          <a href="#"><i class="fa fa-google"></i></a>
        </p>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2025 Cafe Haven. All rights reserved.</p>
    </div>
  </footer>

</body>
</html>