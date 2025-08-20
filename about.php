<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>About Us</title>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap">

  <style>
    /* General page styling */
    body {
      margin: 0;
      font-family: 'Poppins', sans-serif;
      background: #F5EBD6; /* Soft beige background */
    }

    /* Heading styling */
    h1 {
      text-align: center;
      font-weight: bold;
      color: #3e2723; /* Dark coffee color */
      padding: 20px;
      margin: 20px auto;
    }

    /* Main container for about section */
    .container-about {
      display: flex;
      width: 90%;
      max-width: 1200px;
      gap: 30px;
      align-items: center;
      margin: 50px auto;
      animation: fadeIn 1.5s ease-in-out; /* Smooth fade-in animation */
    }

    /* Left section containing the image */
    .img-left {
      flex: 2; /* Takes more space than the text */
    }

    .img-left img {
      display: block;
      width: 100%;
      height: auto;
      border-radius: 12px; /* Soft rounded corners */
      border: 3px solid #8B5A2B; 
      box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2); /* Depth effect */
      transition: transform 0.3s ease-in-out; /* Smooth hover effect */
    }

    /* Slight zoom effect when hovering over the image */
    .img-left img:hover {
      transform: scale(1.05);
    }

    /* Right section containing the text */
    .text-right {
      flex: 1;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      background-color: rgb(241, 224, 206); /* Light beige box */
      border: 2px solid #8B5A2B; /* Border for structure */
      padding: 25px;
      border-radius: 8px;
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.1); /* Subtle shadow */
      text-align: center;
      animation: slideIn 1.5s ease-in-out; /* Slide-in animation */
    }

    /* Text content */
    .text-right p {
      font-size: 1.2rem;
      color: #444;
      line-height: 1.8;
      text-align: justify;
      padding: 5px 15px;
      font-style: italic;
      animation: fadeInText 2s ease-in-out; /* Text fade-in effect */
    }

    /* Responsive styling for smaller screens */
    @media (max-width: 768px) {
      .container-about {
        flex-direction: column;
        gap: 20px;
      }

      .img-left img {
        width: 90%;
      }

      .text-right {
        width: 100%;
        padding: 20px;
      }

      .text-right p {
        font-size: 1rem;
        line-height: 1.5;
      }
    }
  </style>
</head>

<body>

  
  <?php include 'nav.php'; //Include the navigation bar
  ?>

  <!-- Page Heading -->
  <h1>About Us</h1>

  <!-- Main about section -->
  <div class="container-about">

    <!-- Image section -->
    <div class="img-left">
      <img src="cafe images/about us.png" alt="Our Cafe and Team">
    </div>

    <!-- Text section -->
    <div class="text-right">
      <p>Welcome to <strong>CAFE HAVEN</strong>! We are passionate about delivering exceptional experiences and bringing people together. Our journey began with a simple vision—to create meaningful solutions that cater to our customers' evolving needs.</p>
      
      <p>Since our establishment in 2023, we have grown through innovation, dedication, and a commitment to excellence. Guided by our core values—integrity, quality, and customer satisfaction—we take pride in crafting seamless experiences and top-tier service.</p>
      
      <p>Thank you for being part of our story. We look forward to serving you and making a positive impact.</p>
    </div>

  </div>

 
  <?php include 'footer.php'; //Include the footer
  ?>

</body>
</html>