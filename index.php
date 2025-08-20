<?php
session_start();
if (isset($_SESSION["user_id"])) {
    echo "<a href='logout.php'></a>";
} else {
    echo "<a href='user_login.php'></a>";
}
?>




<head>
  <style>    
  body {
    margin: 0;
    font-family: Arial, sans-serif;
    background-color: #F5EBD6; 
}
/* Styling  slides */

.slider-container {
       position: relative;
       width: 100vw;
       height: 100vh;
}
      
.slide {
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-size: cover;
      background-position: center;
      opacity: 0;
      transition: opacity 1s ease-in-out;
      margin-top: 10px;
}
        
  .slide.active {
      opacity: 1;
}  
 .text-overlay {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color:rgb(99, 63, 57); 
      text-align: center;
      font-size: 18px;
      background-color:rgb(211, 208, 204);
      padding: 20px;
      border-radius: 10px; 
}
.text-overlay p {
    text-shadow: 1px 1px 5px rgb(143, 92, 84); 
}

</style>

</head>   
<body>  


<?php include 'nav.php';  //Include the navigation bar 
?>





     <!--------------Index---------------->
     <!-- Slide images -->
    <div class="slider-container">
        <div class="slide active" style="background-image: url('cafe images/bac\ 01.jpg');"></div>
        <div class="slide" style="background-image: url('cafe images/bac\ 02.jpg');"></div>
        <div class="slide" style="background-image: url('cafe images/bac\ 03.jpg');"></div>

        <!-- Text overlay -->

        <div class="text-overlay">
            <p>Step into <strong>Cafe Haven</strong> and discover more than just a cafe – find a welcoming space where our community thrives.<br/>
                We're proud to be the spot where neighbors meet with a smile, where creative thoughts are shared over delicious coffee, and where the bonds of friendship are strengthened. <br/>
                Be a part of the energy, the conversation, and the flavor that makes <strong>Cafe Haven</strong> a true community cornerstone.<br/>
                We can't wait to welcome you into our story.</p>
        </div>
    </div>

    <script>
      // Select all slides in the slider
        const slides = document.querySelectorAll('.slide');
        let currentIndex = 0;

        // Function to show the slide at a given index
        function showSlide(index) {
            slides.forEach(slide => slide.classList.remove('active'));
            slides[index].classList.add('active');
        }

        // Function to move to the next slide

        function nextSlide() {
            currentIndex = (currentIndex + 1) % slides.length;
            showSlide(currentIndex);
        }

        // Change slide every 3 seconds (adjust as needed)
        setInterval(nextSlide, 3000);
    </script>
 

 
    <?php include 'footer.php';// Include the footer
 ?>

</body>
</html>