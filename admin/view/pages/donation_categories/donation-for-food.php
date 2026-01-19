<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Food Donation Program</title>

  <!-- Animate.css CDN -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

  <!-- Optional: Bootstrap for layout support (if you're using col-md-6, etc.) -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css"/>

  <style>
    .hover-text {
      color: green;
      font-size: 24px;
      transition: all color 0.5s ease;
    }

    .hover-text:hover {
      color: red;
      font-size: 26px;
    }

    .text-center {
      text-align: center;
    }
    .hover-text02 {
      color: white;
      transition: all color 0.5s ease;
    }

    .hover-text02:hover {
      color: red;
      
    }
    .image-wrapper {
      width: 100%;
      max-width: 600px;
      height: 400px;
      overflow: hidden;
      position: relative;
      margin: auto;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .hover-image {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform 0.3s ease;
      display: block;
    }

    .hover-image:hover {
      transform: scale(1.1);
    }

    .caption-text {
      text-align: center;
      font-size: 22px;
      margin-top: 20px;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .image-wrapper {
        max-width: 90%;
        height: auto;
        aspect-ratio: 3 / 2; /* for responsiveness */
      }

      .caption-text {     
        font-size: 18px;    
      }
    }
  </style>

</head>
<body>
  <div class="container-fluid"> 
    <!-- Welcome Section -->
    <div>
      <h1 class="text-center animate__animated animate__fadeInLeft" style="color: green">
        Welcome to Food Donation Program
      </h1>
      <br><br>
    </div>

    <div class="text-center animate__animated animate__fadeInRight">
      <a href="create-donation" class="btn btn-info">Donate Now</a>
    </div>

    <!-- First Image Row -->
    <div class="row mt-4">
       <div class="col-md-6 col-sm-12 p-2  animate__animated animate__fadeInLeft">
          <div class="card overflow-hidden">
            <img src="dist/assets-image/img07.jpg" class="img-fluid hover-image rounded" alt="food-donation" >
          </div>
      </div>
      <div class="col-md-6 col-sm-12 p-2  animate__animated animate__fadeInRight">
        <div class="card overflow-hidden">
            <img src="dist/assets-image/img06.jpg" class="img-fluid hover-image rounded" alt="food-donation" >
        </div>          
      </div>
    </div>

    <!-- Why Donate Section -->
    <h1 class="text-center animate__animated animate__fadeInLeft animate__delay-1s" style="color: green">
      Why Donate Food?
    </h1>
    <h4 class="text-center animate__animated animate__fadeInRight animate__delay-1s" style="color: green">
      Your food donations can make a significant impact on the lives of those in need. 
      By donating food, you are helping to reduce hunger and food waste in our community. 
      It helps to ensure that everyone has access to nutritious meals and can lead a healthier life.
    </h4>

    <!-- Second Image Row -->
     <div class="row mt-4">
       <div class="col-md-6 col-sm-12 p-2  animate__animated animate__fadeInLeft animate__delay-1s">
          <div class="card overflow-hidden">
            <img src="dist/assets-image/img10.jpg" class="img-fluid hover-image rounded" alt="food-donation" >
          </div>
      </div>
      <div class="col-md-6 col-sm-12 p-2  animate__animated animate__fadeInRight animate__delay-1s">
        <div class="card overflow-hidden">
            <img src="dist/assets-image/img33.jpg" class="img-fluid hover-image rounded" alt="food-donation" >
        </div>          
      </div>
    </div>

    <!-- How to Donate Section -->
    <h1 class="text-center animate__animated animate__fadeInLeft animate__delay-2s" style="color: green">
      How to Donate Food?
    </h1>
    <h4 class="text-center animate__animated animate__fadeInRight animate__delay-2s" style="color: green">
      Donating food is easy! Here are the steps you can follow:
    </h4>

    <ol class="text-center animate__animated animate__fadeInLeft animate__delay-2s" style="color: green">
      <li>
        <h5>Step 1:</h5>
        <h6>Gather your non-perishable food items.</h6>
      </li>
      <li>
        <h5>Step 2:</h5>
        <h6>Contact your local food bank or charity to find out their donation guidelines.</h6>
      </li>
      <li>
        <h5>Step 3:</h5>
        <h6>Drop off your donations at the designated location.</h6>
      </li>
    </ol>
  </div>
</body>
</html>


<div class="row">        
              <div class="col-md-6 col-sm-12 animate__animated animate__fadeInLeft">
                  <div class="card overflow-hidden">
                      <img src="dist/images/do01.jpg" class="img-fluid hover-image rounded " alt="dmlogo"> 
                  </div>
                  <div class="card-body">
                      <h4 class="card-title text-center hover-text">Charity begins at home..</h4>
                  </div>
              </div>                   
              <div class="col-md-6 col-sm-12 animate__animated animate__fadeInRight">
                  <div class="card overflow-hidden">
                      <img src="dist/images/do02.jpg" class="img-fluid hover-image rounded " alt="dmlogo"> 
                  </div>
                  <div class="card-body">
                       <h4 class="card-title text-center hover-text">Donation is only for humanity..</h4>
                  </div>
              </div>                   
          </div> 