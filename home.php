<?php

include 'config.php';
session_start();

// page redirect
$usermail="";
$usermail=$_SESSION['usermail'];
if($usermail == true){

}else{
  header("location: index.php");
}

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./css/home.css">
    <title>WondersofChh. Shambhajinagar - Multi-Hostel Booking</title>
    <!-- boot -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <!-- fontowesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.0/css/all.min.css" integrity="sha512-xh6O/CkQoPOWDdYTDqeRdPCVd1SpvCA9XXcUnZS2FmJNp1coAFzvtCN9BmamE+4aHK8yyUHUSCcJHgXloTyT2A==" crossorigin="anonymous" referrerpolicy="no-referrer"/>
    <!-- sweet alert -->
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <link rel="stylesheet" href="./admin/css/roombook.css">
    <style>
      #guestdetailpanel{
        display: none;
      }
      #guestdetailpanel .middle{
        height: 450px;
      }
    </style>
</head>

<body>
  <nav>
    <div class="logo">
      <img class="bluebirdlogo" src="./image/bluebirdlogo.png" alt="logo">
      <p>WondersofChh</p>
    </div>
    <ul class="nav-menu">
      <li><a href="#firstsection">Home</a></li>
      <li><a href="#attractionssection">Attractions</a></li>
      <li><a href="#secondsection">Rooms</a></li>
      <li><a href="#hostelsection">Hostels</a></li>
      <li><a href="#thirdsection">Facilities</a></li>
      <li><a href="#contactus">Contact</a></li>
    </ul>
    <div class="nav-logout">
      <a href="./logout.php"><button class="btn btn-danger">Logout</button></a>
    </div>
  </nav>

  <section id="firstsection" class="carousel slide carousel_section" data-bs-ride="carousel">
    <div class="carousel-inner">
        <div class="carousel-item active">
            <img class="carousel-image" src="./image/hotel1.png">
        </div>
        <div class="carousel-item">
            <img class="carousel-image" src="./image/hotel2.png">
        </div>
        
        <div class="welcomeline">
          <h1 class="welcometag">Welcome to heaven on earth</h1>
        </div>

      <!-- bookbox -->
      <div id="guestdetailpanel">
        <form action="" method="POST" class="guestdetailpanelform">
            <div class="head">
                <h3>RESERVATION</h3>
                <i class="fa-solid fa-circle-xmark" onclick="closebox()"></i>
            </div>
            <div class="middle">
                <div class="guestinfo">
                    <h4>Guest information</h4>
                    <input type="text" name="Name" placeholder="Enter Full name">
                    <input type="email" name="Email" placeholder="Enter Email">

                    <?php
                    $countries = array("Afghanistan", "Albania", "Algeria", "American Samoa", "Andorra", "Angola", "Anguilla", "Antarctica", "Antigua and Barbuda", "Argentina", "Armenia", "Aruba", "Australia", "Austria", "Azerbaijan", "Bahamas", "Bahrain", "Bangladesh", "Barbados", "Belarus", "Belgium", "Belize", "Benin", "Bermuda", "Bhutan", "Bolivia", "Bosnia and Herzegowina", "Botswana", "Bouvet Island", "Brazil", "British Indian Ocean Territory", "Brunei Darussalam", "Bulgaria", "Burkina Faso", "Burundi", "Cambodia", "Cameroon", "Canada", "Cape Verde", "Cayman Islands", "Central African Republic", "Chad", "Chile", "China", "Christmas Island", "Cocos (Keeling) Islands", "Colombia", "Comoros", "Congo", "Congo, the Democratic Republic of the", "Cook Islands", "Costa Rica", "Cote d'Ivoire", "Croatia (Hrvatska)", "Cuba", "Cyprus", "Czech Republic", "Denmark", "Djibouti", "Dominica", "Dominican Republic", "East Timor", "Ecuador", "Egypt", "El Salvador", "Equatorial Guinea", "Eritrea", "Estonia", "Ethiopia", "Falkland Islands (Malvinas)", "Faroe Islands", "Fiji", "Finland", "France", "France Metropolitan", "French Guiana", "French Polynesia", "French Southern Territories", "Gabon", "Gambia", "Georgia", "Germany", "Ghana", "Gibraltar", "Greece", "Greenland", "Grenada", "Guadeloupe", "Guam", "Guatemala", "Guinea", "Guinea-Bissau", "Guyana", "Haiti", "Heard and Mc Donald Islands", "Holy See (Vatican City State)", "Honduras", "Hong Kong", "Hungary", "Iceland", "India", "Indonesia", "Iran (Islamic Republic of)", "Iraq", "Ireland", "Israel", "Italy", "Jamaica", "Japan", "Jordan", "Kazakhstan", "Kenya", "Kiribati", "Korea, Democratic People's Republic of", "Korea, Republic of", "Kuwait", "Kyrgyzstan", "Lao, People's Democratic Republic", "Latvia", "Lebanon", "Lesotho", "Liberia", "Libyan Arab Jamahiriya", "Liechtenstein", "Lithuania", "Luxembourg", "Macau", "Macedonia, The Former Yugoslav Republic of", "Madagascar", "Malawi", "Malaysia", "Maldives", "Mali", "Malta", "Marshall Islands", "Martinique", "Mauritania", "Mauritius", "Mayotte", "Mexico", "Micronesia, Federated States of", "Moldova, Republic of", "Monaco", "Mongolia", "Montserrat", "Morocco", "Mozambique", "Myanmar", "Namibia", "Nauru", "Nepal", "Netherlands", "Netherlands Antilles", "New Caledonia", "New Zealand", "Nicaragua", "Niger", "Nigeria", "Niue", "Norfolk Island", "Northern Mariana Islands", "Norway", "Oman", "Pakistan", "Palau", "Panama", "Papua New Guinea", "Paraguay", "Peru", "Philippines", "Pitcairn", "Poland", "Portugal", "Puerto Rico", "Qatar", "Reunion", "Romania", "Russian Federation", "Rwanda", "Saint Kitts and Nevis", "Saint Lucia", "Saint Vincent and the Grenadines", "Samoa", "San Marino", "Sao Tome and Principe", "Saudi Arabia", "Senegal", "Seychelles", "Sierra Leone", "Singapore", "Slovakia (Slovak Republic)", "Slovenia", "Solomon Islands", "Somalia", "South Africa", "South Georgia and the South Sandwich Islands", "Spain", "Sri Lanka", "St. Helena", "St. Pierre and Miquelon", "Sudan", "Suriname", "Svalbard and Jan Mayen Islands", "Swaziland", "Sweden", "Switzerland", "Syrian Arab Republic", "Taiwan, Province of China", "Tajikistan", "Tanzania, United Republic of", "Thailand", "Togo", "Tokelau", "Tonga", "Trinidad and Tobago", "Tunisia", "Turkey", "Turkmenistan", "Turks and Caicos Islands", "Tuvalu", "Uganda", "Ukraine", "United Arab Emirates", "United Kingdom", "United States", "United States Minor Outlying Islands", "Uruguay", "Uzbekistan", "Vanuatu", "Venezuela", "Vietnam", "Virgin Islands (British)", "Virgin Islands (U.S.)", "Wallis and Futuna Islands", "Western Sahara", "Yemen", "Yugoslavia", "Zambia", "Zimbabwe");
                    ?>

                    <select name="Country" class="selectinput">
						<option value selected >Select your country</option>
                        <?php
							foreach($countries as $key => $value):
							echo '<option value="'.$value.'">'.$value.'</option>';
                            //close your tags!!
							endforeach;
						?>
                    </select>
                    <input type="text" name="Phone" placeholder="Enter Phoneno">
                </div>

                <div class="line"></div>

                <div class="reservationinfo">
                    <h4>Reservation information</h4>
                    <select name="RoomType" class="selectinput">
						<option value selected >Type Of Room</option>
                        <option value="Superior Room">SUPERIOR ROOM</option>
                        <option value="Deluxe Room">DELUXE ROOM</option>
						<option value="Guest House">GUEST HOUSE</option>
						<option value="Single Room">SINGLE ROOM</option>
                    </select>
                    <select name="Bed" class="selectinput">
						<option value selected >Bedding Type</option>
                        <option value="Single">Single</option>
                        <option value="Double">Double</option>
						<option value="Triple">Triple</option>
                        <option value="Quad">Quad</option>
						<option value="None">None</option>
                    </select>
                    <select name="NoofRoom" class="selectinput">
						<option value selected >No of Room</option>
                        <option value="1">1</option>
                        <!-- <option value="1">2</option>
                        <option value="1">3</option> -->
                    </select>
                    <select name="Meal" class="selectinput">
						<option value selected >Meal</option>
                        <option value="Room only">Room only</option>
                        <option value="Breakfast">Breakfast</option>
						<option value="Half Board">Half Board</option>
						<option value="Full Board">Full Board</option>
					</select>
                    <div class="datesection">
                        <span>
                            <label for="cin"> Check-In</label>
                            <input name="cin" type ="date">
                        </span>
                        <span>
                            <label for="cin"> Check-Out</label>
                            <input name="cout" type ="date">
                        </span>
                    </div>
                </div>
            </div>
            <div class="footer">
                <button class="btn btn-success" name="guestdetailsubmit">Submit</button>
            </div>
        </form>

        <!-- ==== room book php ====-->
        <?php       
            if (isset($_POST['guestdetailsubmit'])) {
                $Name = $_POST['Name'];
                $Email = $_POST['Email'];
                $Country = $_POST['Country'];
                $Phone = $_POST['Phone'];
                $RoomType = $_POST['RoomType'];
                $Bed = $_POST['Bed'];
                $NoofRoom = $_POST['NoofRoom'];
                $Meal = $_POST['Meal'];
                $cin = $_POST['cin'];
                $cout = $_POST['cout'];

                if($Name == "" || $Email == "" || $Country == ""){
                    echo "<script>swal({
                        title: 'Fill the proper details',
                        icon: 'error',
                    });
                    </script>";
                }
                else{
                    $sta = "NotConfirm";
                    $sql = "INSERT INTO roombook(Name,Email,Country,Phone,RoomType,Bed,NoofRoom,Meal,cin,cout,stat,nodays) VALUES ('$Name','$Email','$Country','$Phone','$RoomType','$Bed','$NoofRoom','$Meal','$cin','$cout','$sta',datediff('$cout','$cin'))";
                    $result = mysqli_query($conn, $sql);

                    
                        if ($result) {
                            echo "<script>swal({
                                title: 'Reservation successful',
                                icon: 'success',
                            });
                        </script>";
                        } else {
                            echo "<script>swal({
                                    title: 'Something went wrong',
                                    icon: 'error',
                                });
                        </script>";
                        }
                }
            }
            ?>
          </div>

    </div>
  </section>

  <!-- Attractions & Culture Showcase Section -->
  <section id="attractionssection">
    <h1 class="attractions-title">≼ Wonders Chhatrapati Sambhajinagar ≽</h1>
    <p class="attractions-subtitle">Explore the Rich Heritage, Culture, and Wonders of the City</p>
    
    <div class="attractions-grid">
      <!-- Ajanta Caves -->
      <div class="attraction-card">
        <div class="attraction-image ajanta-caves" style="background-image: url('https://cdn.britannica.com/70/153470-050-F4594C27/Ajanta-Caves-Maharashtra-India.jpg');"></div>
        <div class="attraction-info">
          <h3>Ajanta Caves</h3>
          <p class="period">📅 2nd Century BCE - 5th Century CE</p>
          <p class="description">UNESCO World Heritage Site featuring 30 exquisite rock-cut Buddhist caves with intricate carvings, sculptures, and murals depicting the life of Buddha and Jataka tales. A masterpiece of ancient Indian architecture and art.</p>
          <div class="tags">
            <span class="tag">UNESCO Site</span>
            <span class="tag">Ancient Art</span>
            <span class="tag">Buddhist Heritage</span>
          </div>
        </div>
      </div>

      <!-- Ellora Caves -->
      <div class="attraction-card">
        <div class="attraction-image ellora-caves" style="background-image: url('https://www.hinduismtoday.com/wp-content/uploads/2024/03/04_DSC_4863_HD.jpg');"></div>
        <div class="attraction-info">
          <h3>Ellora Caves</h3>
          <p class="period">📅 5th Century CE - 12th Century CE</p>
          <p class="description">Remarkable UNESCO World Heritage Site with 34 caves representing Buddhist, Hindu, and Jain traditions. The Kailasa Temple is one of the largest monolithic structures ever built, carved from a single rock.</p>
          <div class="tags">
            <span class="tag">UNESCO Site</span>
            <span class="tag">Multi-Faith</span>
            <span class="tag">Monolithic Art</span>
          </div>
        </div>
      </div>

      <!-- Bibi Ka Maqbara -->
      <div class="attraction-card">
        <div class="attraction-image bibi-maqbara" style="background-image: url('https://www.theislamicheritage.com/uploads/submission_images/756_IMG_20211110_195804.JPG');"></div>
        <div class="attraction-info">
          <h3>Bibi Ka Maqbara</h3>
          <p class="period">📅 Built 1660-1661 CE</p>
          <p class="description">The "Taj of the Deccan" - a stunning Mughal mausoleum built by Emperor Aurangzeb's son for his mother Dilras Banu Begum. This white marble masterpiece showcases intricate inlay work and beautiful gardens, inspired by the famous Taj Mahal.</p>
          <div class="tags">
            <span class="tag">Mughal Architecture</span>
            <span class="tag">Marble Inlay</span>
            <span class="tag">Historic Monument</span>
          </div>
        </div>
      </div>

      <!-- Gates of Aurangabad -->
      <div class="attraction-card">
        <div class="attraction-image gates" style="background-image: url('https://www.opulentroutes.com/wp-content/uploads/2020/09/jerusalem-gate.jpg');"></div>
        <div class="attraction-info">
          <h3>Historic City Gates</h3>
          <p class="period">📅 17th Century CE</p>
          <p class="description">The iconic "City of 52 Gates" - ancient entry points to the walled city built during the Mughal era. Intricate architectural details showcase the craftsmanship of ancient times. The gates remain symbols of the city's historical significance.</p>
          <div class="tags">
            <span class="tag">Mughal Heritage</span>
            <span class="tag">Architecture</span>
            <span class="tag">City Landmarks</span>
          </div>
        </div>
      </div>

      <!-- Himroo Textiles -->
      <div class="attraction-card">
        <div class="attraction-image himroo" style="background-image: url('https://static.wixstatic.com/media/8ed036_2fd72407eb964c4f86e60d1b4ecf6834~mv2.jpg/v1/fill/w_2500,h_1666,al_c/8ed036_2fd72407eb964c4f86e60d1b4ecf6834~mv2.jpg');"></div>
        <div class="attraction-info">
          <h3>Himroo Textiles</h3>
          <p class="period">📅 Medieval - Present</p>
          <p class="description">Ancient tradition of weaving Himroo fabric - a blend of silk and cotton unique to Aurangabad. This exquisite craft has been perfected over centuries, creating beautiful shawls and garments known worldwide. Visit local artisans' workshops.</p>
          <div class="tags">
            <span class="tag">Traditional Craft</span>
            <span class="tag">Textile Art</span>
            <span class="tag">Local Heritage</span>
          </div>
        </div>
      </div>

      <!-- Panchakki -->
      <div class="attraction-card">
        <div class="attraction-image panchakki" style="background-image: url('https://upload.wikimedia.org/wikipedia/commons/thumb/3/37/Panchakki_fountain%2C_Aurangabad.jpg/1200px-Panchakki_fountain%2C_Aurangabad.jpg');"></div>
        <div class="attraction-info">
          <h3>Panchakki (Water Mill)</h3>
          <p class="period">📅 17th Century CE</p>
          <p class="description">An ingenious 17th-century water mill featuring an underground water channel spanning 8+ km. The mechanical engineering demonstrates the scientific knowledge of medieval times. Beautiful gardens and a shrine complex add to its charm.</p>
          <div class="tags">
            <span class="tag">Engineering Marvel</span>
            <span class="tag">Water System</span>
            <span class="tag">Historic Site</span>
          </div>
        </div>
      </div>
  </section>
    
  <section id="secondsection"> 
    <img src="./image/homeanimatebg.svg">
    <div class="ourroom">
      <h1 class="head">≼ Our room ≽</h1>
      <div class="roomselect">
        <div class="roombox">
          <div class="hotelphoto h1"></div>
          <div class="roomdata">
            <h2>Superior Room</h2>
            <div class="services">
              <i class="fa-solid fa-wifi"></i>
              <i class="fa-solid fa-burger"></i>
              <i class="fa-solid fa-spa"></i>
              <i class="fa-solid fa-dumbbell"></i>
              <i class="fa-solid fa-person-swimming"></i>
            </div>
            <button class="btn btn-primary bookbtn" onclick="openbookbox()">Book</button>
          </div>
        </div>
        <div class="roombox">
          <div class="hotelphoto h2"></div>
          <div class="roomdata">
            <h2>Delux Room</h2>
            <div class="services">
              <i class="fa-solid fa-wifi"></i>
              <i class="fa-solid fa-burger"></i>
              <i class="fa-solid fa-spa"></i>
              <i class="fa-solid fa-dumbbell"></i>
            </div>
            <button class="btn btn-primary bookbtn" onclick="openbookbox()">Book</button>
          </div>
        </div>
        <div class="roombox">
          <div class="hotelphoto h3"></div>
          <div class="roomdata">
            <h2>Guest Room</h2>
            <div class="services">
              <i class="fa-solid fa-wifi"></i>
              <i class="fa-solid fa-burger"></i>
              <i class="fa-solid fa-spa"></i>
            </div>
            <button class="btn btn-primary bookbtn" onclick="openbookbox()">Book</button>
          </div>
        </div>
        <div class="roombox">
          <div class="hotelphoto h4"></div>
          <div class="roomdata">
            <h2>Single Room</h2>
            <div class="services">
              <i class="fa-solid fa-wifi"></i>
              <i class="fa-solid fa-burger"></i>
            </div>
            <button class="btn btn-primary bookbtn" onclick="openbookbox()">Book</button>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section id="hostelsection">
    <h1 class="head">≼ Our Hostels in Shambhajinagar ≽</h1>
    <p class="hostel-intro">Discover our premium hostel options in Chhatrapati Sambhajinagar - the gateway to heritage and culture</p>
    <div class="hostels-container">
      <div class="hostel-card">
        <div class="hostel-badge">Downtown</div>
        <h3>WondersofChh Downtown</h3>
        <p class="location"><i class="fa-solid fa-map-pin"></i> Station Road</p>
        <p class="description">Budget-friendly hostel in the heart of the city. Close to all major attractions, railway station, and bus terminal.</p>
        <div class="hostel-features">
          <span class="feature"><i class="fa-solid fa-wifi"></i> Free WiFi</span>
          <span class="feature"><i class="fa-solid fa-utensils"></i> Breakfast</span>
          <span class="feature"><i class="fa-solid fa-star"></i> 4.5★</span>
        </div>
        <p class="contact">📞 7000000001</p>
      </div>

      <div class="hostel-card">
        <div class="hostel-badge">Heritage</div>
        <h3>WondersofChh Heritage</h3>
        <p class="location"><i class="fa-solid fa-map-pin"></i> Near Bibi Ka Maqbara</p>
        <p class="description">Luxury hostel with heritage charm. Perfect for history enthusiasts near UNESCO World Heritage sites - Ajanta & Ellora Caves.</p>
        <div class="hostel-features">
          <span class="feature"><i class="fa-solid fa-wifi"></i> Premium WiFi</span>
          <span class="feature"><i class="fa-solid fa-concierge-bell"></i> Concierge</span>
          <span class="feature"><i class="fa-solid fa-star"></i> 4.8★</span>
        </div>
        <p class="contact">📞 7000000002</p>
      </div>

      <div class="hostel-card">
        <div class="hostel-badge">Social</div>
        <h3>WondersofChh Backpackers</h3>
        <p class="location"><i class="fa-solid fa-map-pin"></i> Cidco Area</p>
        <p class="description">Vibrant social hostel for young travelers. Great amenities, common areas, and organized city tours to explore Shambhajinagar.</p>
        <div class="hostel-features">
          <span class="feature"><i class="fa-solid fa-people-group"></i> Social Events</span>
          <span class="feature"><i class="fa-solid fa-person-hiking"></i> City Tours</span>
          <span class="feature"><i class="fa-solid fa-star"></i> 4.3★</span>
        </div>
        <p class="contact">📞 7000000003</p>
      </div>

      <div class="hostel-card">
        <div class="hostel-badge">Comfort</div>
        <h3>WondersofChh Comfort</h3>
        <p class="location"><i class="fa-solid fa-map-pin"></i> Airport Road</p>
        <p class="description">Comfortable rooms with premium facilities. Close to airport and railway station. Perfect for business and leisure travelers.</p>
        <div class="hostel-features">
          <span class="feature"><i class="fa-solid fa-tv"></i> Smart TV</span>
          <span class="feature"><i class="fa-solid fa-bed"></i> AC Rooms</span>
          <span class="feature"><i class="fa-solid fa-star"></i> 4.6★</span>
        </div>
        <p class="contact">📞 7000000004</p>
      </div>
    </div>
  </section>

  <section id="thirdsection">
    <h1 class="head">≼ Facilities ≽</h1>
    <div class="facility">
      <div class="box">
        <h2>Swiming pool</h2>
      </div>
      <div class="box">
        <h2>Spa</h2>
      </div>
      <div class="box">
        <h2>24*7 Restaurants</h2>
      </div>
      <div class="box">
        <h2>24*7 Gym</h2>
      </div>
      <div class="box">
        <h2>Heli service</h2>
      </div>
    </div>
  </section>

  <section id="contactus">
    <div class="social">
      <i class="fa-brands fa-instagram"></i>
      <i class="fa-brands fa-facebook"></i>
      <i class="fa-solid fa-envelope"></i>
    </div>
    <div class="cityinfo">
      <h4>About Chhatrapati Sambhajinagar</h4>
      <p>Chhatrapati Sambhajinagar (formerly Aurangabad), located in Maharashtra, India, is a historic city known for its rich Mughal heritage and architectural wonders. Home to the UNESCO World Heritage Sites of Ajanta and Ellora Caves, the city is famous for its iconic Bibi Ka Maqbara (the "Taj of the Deccan"), stunning gates, and traditional Himroo textile craftsmanship. With a vibrant culture blending Mughal and Marathi traditions, it serves as a perfect destination for travelers seeking history, art, and authentic experiences.</p>
    </div>
  </section>
</body>

<script>

    var bookbox = document.getElementById("guestdetailpanel");

    openbookbox = () =>{
      bookbox.style.display = "flex";
    }
    closebox = () =>{
      bookbox.style.display = "none";
    }
</script>
</html>