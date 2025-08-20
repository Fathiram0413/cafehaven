<!DOCTYPE html>
<html lang="en">
<head>
    <title>Choose Your Table</title>
    <style>
        /* General page styling */
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #F5EBD6; 
        }

        /* Page title styling */
        h1 {
            text-align: center; 
            color: #3e2723; /* Coffee-brown color */
            padding: 20px; 
            margin: 20px auto;
        }

        /* Grid container for table options */
        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); /* Flexible grid layout */
            gap: 30px; /* Space between grid items */
            padding: 30px;
        }

        /* Styling for individual table options */
        .table-option {
            background-color: rgb(233, 221, 206); /* Light beige box */
            padding: 15px; 
            border-radius: 8px; /* Rounded corners */
            box-shadow: 0 4px 8px rgba(0,0,0,0.2); /* Soft shadow effect */
            text-align: center; 
            cursor: pointer;
        }

        /* Image styling  */
        .table-option img {
            width: 100%; /* Makes images responsive */
            border-radius: 5px; /* Slight rounded edges */
        }

        /* Heading inside table option */
        .table-option h3 {
            margin: 10px 0; 
            color: black;
        }

        /* Button styling  */
        .table-option button {
            background-color: #6b4226; /* Dark brown button */
            color: white; 
            padding: 10px;
            border-radius: 5px; 
            cursor: pointer; 
            border: none;
        }

        /* Button hover effect */
        .table-option button:hover {
            background-color: #8b5739;
        }
    </style>

    <script>
        /**
         *  reservation form
         */
        function goToReserveForm(tableType) {
            window.location.href = 'reserve_form.php?table_type=' + encodeURIComponent(tableType);
        }
    </script>
</head>
<body>

 
    <?php include 'nav.php'; //Include navigation bar
    ?>

    <h1>Choose Your Table</h1>

    <!-- Grid container for table selection -->
    <div class="grid-container">

        <!-- Outdoor Seating -->
        <div class="table-option">
            <img src="cafe images/Outdoor Seating.png" alt="Outdoor Seating">
            <h3>Outdoor Seating</h3>
            <button onclick="goToReserveForm('Outdoor Seating')">Reserve Now</button>
        </div>

        <!-- Indoor Seating -->
        <div class="table-option">
            <img src="cafe images/Indoor Seating.png" alt="Indoor Seating">
            <h3>Indoor Seating</h3>
            <button onclick="goToReserveForm('Indoor Seating')">Reserve Now</button>
        </div>

        <!-- Private Booth -->
        <div class="table-option">
            <img src="cafe images/Private Booth.png" alt="Private Booth">
            <h3>Private Booth</h3>
            <button onclick="goToReserveForm('Private Booth')">Reserve Now</button>
        </div>

        <!-- Rooftop Dining -->
        <div class="table-option">
            <img src="cafe images/Rooftop Dining.png" alt="Rooftop Dining">
            <h3>Rooftop Dining</h3>
            <button onclick="goToReserveForm('Rooftop Dining')">Reserve Now</button>
        </div>

        <!-- Window-side Tables -->
        <div class="table-option">
            <img src="cafe images/window view.png" alt="Window-side Tables">
            <h3>Window-side Tables</h3>
            <button onclick="goToReserveForm('Window-side Tables')">Reserve Now</button>
        </div>

        <!-- Lounge Area -->
        <div class="table-option">
            <img src="cafe images/Lounge Area.png" alt="Lounge Area">
            <h3>Lounge Area</h3>
            <button onclick="goToReserveForm('Lounge Area')">Reserve Now</button>
        </div>

        <!-- VIP Private Dining -->
        <div class="table-option">
            <img src="cafe images/VIP Private Dining.png" alt="VIP Private Dining">
            <h3>VIP Private Dining</h3>
            <button onclick="goToReserveForm('VIP Private Dining')">Reserve Now</button>
        </div>

        <!-- Garden Patio Seating -->
        <div class="table-option">
            <img src="cafe images/Garden Patio Seatin.png" alt="Garden Patio Seating">
            <h3>Garden Patio Seating</h3>
            <button onclick="goToReserveForm('Garden Patio Seating')">Reserve Now</button>
        </div>

    </div>

   
    <?php include 'footer.php'; //Include footer
    ?>

</body>
</html>