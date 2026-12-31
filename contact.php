<!DOCTYPE html>
<html>
<head>
    <title>Contact - Noah Garza</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="icon" type="image/x-icon" href="https://csci.lakeforest.edu/~garzanda/images/ngpurple.png">
  <link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@300..700&display=swap" rel="stylesheet">
  <script src="https://kit.fontawesome.com/22fba38081.js" crossorigin="anonymous"></script>
  <style type="text/css">


    @font-face {
      font-family: "Sylvie";
      src: url("/~garzanda/portfolio/fonts/Sylvie/Sylvie.otf");
    }

    .sylvie-font {
      font-family: "Sylvie", sans-serif;
      font-optical-sizing: auto;
    }

    .quicksand-font {
      font-family: "Quicksand", sans-serif;
      font-optical-sizing: auto;
      font-weight: 400pt;
      font-style: normal;
    }

  	div.responsive_content_wrapper {
      max-width: 1000px;
      margin: auto;
    }

    body {
      background-color: #F5F0E9;
    }

    a {
      text-decoration: none;;
    }
    
    h3 {
      font-family: "Quicksand", sans-serif;
    }

    li a {
        padding: 0px 12px;
      }
      
    @media (min-width: 1px) {
    h1, h2 {
      font-family: "Sylvie", sans-serif;
      font-size: 6vw;
    }

    h3 {
      font-size: 3.5vw;
    }
  }

    @media (min-width:601px) {   /* Tablet */
      li a {
        padding: 0px 12px;
      }
      
      h1, h2 {
      font-family: "Sylvie", sans-serif;
      font-size: 4.6vw;
  }

    h3 {
      font-size: 2.5vw;
    }
    }

    @media (min-width:993px) {  /* Desktop */
      li a {
        padding: 0 40px;
      }
      
      h1, h2 {
      font-family: "Sylvie", sans-serif;
      font-size: 3vw;
  }

    h3 {
      font-size: 1.5vw;
    }
    }

    .my-home-logo {
      width: 100px;
      height: 100px;
      padding: 2px;
    }
    .home {
      padding: 5px 18px;
    }
    
    ul.navbar {
      list-style-type: none;
      margin: 0;
      padding: 0;
      overflow: hidden;
      background-color: rgba(0, 0, 0, 0.0);
      font-size: 1.6vh;
    }
    
    .navbar li {
      float: right;
      height: 120px; /* Match the height of the navbar */
    }
    
    .navbar li a {
      display: inline-block;
      color: white;
      text-align: center;
      text-decoration: none;
      line-height: 115px; /* Match the height of the navbar */
      height: 100%; /* Ensure the link fills the li */
    }
    
    .navbar li a:hover:not(.active) {
      background-color: #111;
    }
    
    .active {
      color: #151515;
    }

    #burger {
      padding-right: 40px;

    }

    .under-landing {
      background-color: #151515;
      height: 100vh;
    }

    .burger-button {
      padding: 0px 12px;
      margin-right: 30px;
    }

  </style>

</head>
<body class="quicksand-font">
  <div class="landing-page">
    <ul id="top" class="navbar">
      <li class="w3-bar-item" style="float:left;"><a href="https://csci.lakeforest.edu/~garzanda/portfolio/index.php"><img class="my-home-logo" src="/~garzanda/portfolio/images/whitenglogo.png"></a></li>
      <li class="w3-bar-item w3-hide-small"><a href="https://csci.lakeforest.edu/~garzanda/portfolio/contact/contact.php">CONTACT</a></li>
      <li class="w3-bar-item w3-hide-small"><a href="https://csci.lakeforest.edu/~garzanda/portfolio/photography.php">PHOTOGRAPHY</li></a>
      <li class="w3-bar-item w3-hide-small"><a href="https://csci.lakeforest.edu/~garzanda/portfolio/graphics.php">GRAPHICS</li></a>
      <li class="w3-bar-item w3-hide-small"><a href="https://csci.lakeforest.edu/~garzanda/portfolio/about.php">ABOUT</a></li>
      <li class="w3-bar-item w3-hide-small"><a class="active" href="https://csci.lakeforest.edu/~garzanda/portfolio/index.php">HOME</a></li>
      <li><a href="javascript:void(0)" class="burger-button w3-xxxlarge w3-bar-item w3-button w3-right w3-hide-large w3-hide-medium" onclick="myFunction()">&#9776;</a></li>
    </ul>
  
    <div id="burger" class="w3-bar-block w3-light-grey w3-hide w3-hide-large w3-hide-medium">
      <a href="https://csci.lakeforest.edu/~garzanda/portfolio/index.php" class="w3-bar-item w3-button">Home</a>
      <a href="https://csci.lakeforest.edu/~garzanda/portfolio/about.php" class="w3-bar-item w3-button">About</a>
      <a href="https://csci.lakeforest.edu/~garzanda/portfolio/photography.php" class="w3-bar-item w3-button">Photography</a>
      <a href="https://csci.lakeforest.edu/~garzanda/portfolio/graphics.php" class="w3-bar-item w3-button">Graphics</a>
      <a href="https://csci.lakeforest.edu/~garzanda/portfolio/contact/contact.php" class="w3-bar-item w3-button">Contact</a>
    </div>
  <script>
    function myFunction() {
      var x = document.getElementById("burger");
      if (x.className.indexOf("w3-show") == -1) {
        x.className += " w3-show";
      } else { 
        x.className = x.className.replace(" w3-show", "");
      }
    }
  </script><style type="text/css">

    .landing-page {
        background-image: url('/~garzanda/portfolio/images/photography/oc-photo2.jpg');
        background-size: cover;
        background-position: center;
        height: 100vh;
    }

.contact-container {
    background-color:rgba(242, 242, 242, 0.7);
    padding: 0px;
    margin: 35px;
    border-radius: 5px;
    height: 80vh;
}

h1 {
    font-family: "Sylvie", sans-serif;
}

</style>
<div class="contact-container w3-container">
    <br><br>
    <h1 class="w3-center">Contact Me</h1>
    <p class="w3-center">I would love to hear from you!<br>Please fill out the form below to get in touch.</p>

    <div class="row w3-padding">
        <div class="w3-col l3 m2 w3-padding">
        </div>
        <div class="w3-col l6 m8 w3-padding">
            <form method="post" action="contact_engine.php" class="w3-container w3-card-4 w3-light-grey w3-text-black w3-margin">
            
            <div class="w3-row w3-section">
            <div class="w3-col" style="width:50px"><i class="w3-xxlarge fa fa-user"></i></div>
                <div class="w3-rest">
                <input  type="text" name="Name" id="Name" placeholder="Name" class="w3-input w3-border">
                </div>
            </div>

            <div class="w3-row w3-section">
            <div class="w3-col" style="width:50px"><i class="w3-xxlarge fa fa-envelope-o"></i></div>
                <div class="w3-rest">
                <input type="text" name="Email" id="Email" placeholder="Email" class="w3-input w3-border">
                </div>
            </div>

            <div class="w3-row w3-section">
            <div class="w3-col" style="width:50px"><i class="w3-xxlarge fa fa-phone"></i></div>
                <div class="w3-rest">
                <input type="text" name="Phone" id="Phone" placeholder="Phone" class="w3-input w3-border">
                </div>
            </div>

            <div class="w3-row w3-section">
            <div class="w3-col" style="width:50px"><i class="w3-xxlarge fa fa-pencil"></i></div>
                <div class="w3-rest">
                <input name="Message" id="Message" rows="10" type="text" placeholder="Message" class="w3-input w3-border">
                </div>
            </div>

            <button type="submit" class="w3-button w3-block w3-section w3-dark-grey w3-ripple w3-padding">Send</button>

            </form>
            </div>
            <div class="w3-col l3 m2 w3-padding">
            </div>
        </div>
    </div>

</div>

<style>
    .footer-bar {
      background-color: #151515;
      color: white;
      text-align: center;
      height: 80px;
    }
    .footer-nav {
      list-style-type: none;
      padding: 0;
      text-align: left;
    }
    .footer-nav li {
      display: block;
      margin: 0 5px;
      padding: 5px;
    }
    .right-side {
      text-align: right;
      padding: 50px;
    }


    @media (min-width: 1px) {
      .footer-bar {
        font-size: 1.2vh;
      }
    }

    @media (min-width:601px) {   /* Tablet */
      .footer-bar {
        font-size: 1.5vh;
      }
    }


    </style>
    
      <div class="footer-bar">
        <div class="w3-container w3-white">
          <ul class="footer-nav w3-left">
            <li><a href="https://csci.lakeforest.edu/~garzanda/portfolio/index.php">HOME</a></li>
            <li><a href="https://csci.lakeforest.edu/~garzanda/portfolio/about.php">ABOUT</a></li>
            <li><a href="https://csci.lakeforest.edu/~garzanda/portfolio/photography.php">PHOTOGRAPHY</li></a>
            <li><a href="https://csci.lakeforest.edu/~garzanda/portfolio/graphics.php">GRAPHICS</li></a>
            <li><a href="https://csci.lakeforest.edu/~garzanda/portfolio/contact/contact.php">CONTACT</a></li>
          </ul>
          <div class="right-side w3-container w3-right">
            <p>
              <button onclick="scrollToTop(event)" style="background: none; border: none; cursor: pointer;">
              <img src="/~garzanda/portfolio/images/up-arrow.png" alt="Up Arrow" style="width: 35px; height: 30px; padding-left: 10px;">
              </button>
              <br>
              <a href="#top" onclick="scrollToTop(event)">Go Up</a>
              
            </p>
            <script>
              function scrollToTop(event) {
                event.preventDefault();
                window.scrollTo({
                  top: 0,
                  behavior: 'smooth'
                });
              }
            </script>
            <p>© 2025 Noah Garza Design</p>
          </div
        </div>
      </div>
</body>
</html>
