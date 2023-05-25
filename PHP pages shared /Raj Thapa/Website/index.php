<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Carltron Fitness</title>
    <!-- Bootstrap CSS -->

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <!-- Bootstrap javascript -->

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- customized CSS-->
    <link rel="stylesheet" href="style.css" />

    <script
      src="https://kit.fontawesome.com/c9d372f5b0.js"
      crossorigin="anonymous"
    ></script>
  </head>

  <body>
    <!-- Nav-bar-->
    <nav class="navbar fixed-top navbar-expand-lg navbar-light bg-danger">
      <div class="container">
        <a href="#" class="navbar-brand mb-0 h1">
          <img
            class="logo d-inline-block rounded-circle"
            src="images/Carlton-logo.png"
            alt="logo of gym"
          />
          Carlton Gym</a
        >
        <button
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarNav"
          class="navbar-toggler"
          aria-controls="navbarNav"
          aria-expanded="false"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
          <ul class="navbar-nav navBar">
            <li class="nav-item active">
              <a href="index.html" class="nav-link">Home</a>
            </li>

            <li class="nav-item active">
              <a href="membershipplan.html" class="nav-link"
                >Plan and Packages</a
              >
            </li>

            <li class="nav-item active">
              <a href="trainer.html" class="nav-link">Trainer</a>
            </li>
            <li class="nav-item active">
              <a href="classes.html" class="nav-link">Classes</a>
            </li>
            <li class="nav-item active">
              <a href="contact.html" class="nav-link">Contact Us</a>
            </li>
          </ul>
          <div class="login">
            <a href="login.html" class="btn border">LOG IN</a>
            <a href="registration.html" class="btn border">Join Now</a>
          </div>
        </div>
      </div>
    </nav>
    <!--end nav-bar-->
    <main>
      <!-- Carousel -->
      <div id="demo" class="carousel slide" data-bs-ride="carousel">
        <!-- Indicators/dots -->
        <div class="carousel-indicators">
          <button
            type="button"
            data-bs-target="#demo"
            data-bs-slide-to="0"
            class="active"
          ></button>
          <button
            type="button"
            data-bs-target="#demo"
            data-bs-slide-to="1"
          ></button>
          <button
            type="button"
            data-bs-target="#demo"
            data-bs-slide-to="2"
          ></button>
        </div>

        <!-- The slideshow/carousel -->
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img
              src="images/fitness.jpeg"
              alt="Los Angeles"
              class="d-block"
              style="width: 100%"
            />
            <div class="carousel-caption">
              <h1>No Pain No Gain</h1>
            </div>
          </div>
          <div class="carousel-item">
            <img
              src="images/fitness1.jpeg"
              alt="Chicago"
              class="d-block"
              style="width: 100%"
            />
            <div class="carousel-caption">
              <h1>Keep Moving</h1>
            </div>
          </div>
          <div class="carousel-item">
            <img
              src="images/fitness2.jpeg"
              alt="New York"
              class="d-block"
              style="width: 100%"
            />
            <div class="carousel-caption">
              <h1>Now OR Never</h1>
            </div>
          </div>
        </div>

        <!-- Left and right controls/icons -->
        <button
          class="carousel-control-prev"
          type="button"
          data-bs-target="#demo"
          data-bs-slide="prev"
        >
          <span class="carousel-control-prev-icon"></span>
        </button>
        <button
          class="carousel-control-next"
          type="button"
          data-bs-target="#demo"
          data-bs-slide="next"
        >
          <span class="carousel-control-next-icon"></span>
        </button>
      </div>
      <!-- start Facilities-->
      <div class="container mt-4">
        <div class="row">
          <h2>Our Facilities</h2>
          <div class="col">
            <i class="fa-solid fa-dumbbell fa-lg"></i>
            <p>Free weights</p>

            <i class="fa-sharp fa-solid fa-heart fa-xl"></i>
            <p>Cardio equipment</p>
          </div>
          <div class="col">
            <i class="fa-sharp fa-solid fa-star-shooting"></i>
            <p>No contract Membership</p>
            <i class="fa-solid fa-timer"></i>
            <p>Personal Traning</p>
          </div>
          <div class="col">
            <i class="fa-solid fa-shower"></i>
            <p>Personal Shower</p>
            <i class="fa-solid fa-clock"></i>
            <p>24/7 Access</p>
          </div>
          <div class="col">
            <i class="fa-sharp fa-solid fa-restroom"></i>
            <p>Private Bathroom</p>
            <i class="fa-sharp fa-solid fa-people-group"></i>
            <p>Group Classes</p>
          </div>
          <div class="col">
            <i class="fa-solid fa-tv"></i>
            <p>HDTV</p>
            <i class="fa-regular fa-boxing-glove"></i>
            <p>Strength Traning</p>
          </div>
        </div>
      </div>
      <!-- end Facilities-->
      <!-- Start membership plan section-->
      <div class="container classes">
        <h2 class="text-center">Membership Plan</h2>
        <div class="row gutters">
          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
            <div class="pricing-plan">
              <div class="pricing-header">
                <h4 class="pricing-title">Classic</h4>
                <div class="pricing-cost">$10/week</div>
              </div>
              <ul class="pricing-features">
                <li>The Under 23s</li>
                <li>30% off membership</li>
                <li>Unlimited club and class access</li>
                <li>12 month minimum commitment</li>
              </ul>
              <div class="pricing-footer">
                <a href="#" class="btn btn-primary btn-lg">Select Plan</a>
              </div>
            </div>
          </div>
          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
            <div class="pricing-plan">
              <div class="pricing-header red">
                <h4 class="pricing-title">The Long Termer</h4>
                <div class="pricing-cost">$15/week</div>
              </div>
              <ul class="pricing-features">
                <li>Unlimited club and class access</li>
                <li>Bring a Guest Anytime</li>
                <li>Use of Massage Chairs, Weekly Spray Tanning*, and More</li>
                <li>12 month minimum commitment</li>
              </ul>
              <div class="pricing-footer">
                <a href="#" class="btn btn-danger btn-lg">Select Plan</a>
              </div>
            </div>
          </div>
          <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12">
            <div class="pricing-plan">
              <div class="pricing-header secondary">
                <h4 class="pricing-title">Platinum</h4>
                <div class="pricing-cost">$20/week</div>
              </div>
              <ul class="pricing-features">
                <li>Use of any Carlton Fitness® Worldwide</li>
                <li>Free Wifi*</li>
                <li>Unlimited club and class access</li>
                <li>12 week minimum commitment</li>
              </ul>
              <div class="pricing-footer">
                <a href="#" class="btn btn-success btn-lg">Select Plan</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- End membership plan section-->
      <!-- Start Our team section-->

      <div class="container mt-5">
        <h2 class="text-center">Our Team</h2>
        <div class="d-md-flex login mt-4">
          <div class="card" style="width: 400px">
            <img
              class="card-img-top"
              src="images/manager.jpg"
              alt="Card image"
              style="width: 100%"
            />
            <div class="card-body">
              <h4 class="card-title">Nitesh Thapa</h4>
              <p class="card-text">Manager</p>

              <a href="contact.html" class="btn border">See Profile</a>
            </div>
          </div>
          <br />
          <div class="card" style="width: 400px">
            <img
              class="card-img-top"
              src="images/staff1.jpeg"
              alt="Card image"
              style="width: 100%"
            />
            <div class="card-body">
              <h4 class="card-title">Mary</h4>
              <p class="card-text">Assistant manager</p>
              <a href="contact.html" class="btn border">See Profile</a>
            </div>
          </div>

          <div class="card" style="width: 400px">
            <img
              class="card-img-top"
              src="images/staff2.jpeg"
              alt="Card image"
              style="width: 100%"
            />
            <div class="card-body">
              <h4 class="card-title">Sarah Paulson</h4>
              <p class="card-text">Team member</p>
              <a href="contact.html" class="btn border">See Profile</a>
            </div>
          </div>
          <div class="card" style="width: 400px">
            <img
              class="card-img-top"
              src="images/staff3.jpeg"
              alt="Card image"
              style="width: 100%"
            />
            <div class="card-body">
              <h4 class="card-title">John Doe</h4>
              <p class="card-text">Team member</p>
              <a href="contact.html" class="btn border">See Profile</a>
            </div>
          </div>
        </div>
      </div>
      <!-- End Our team section-->
      <!-- Start Classes section-->

      <div class="container mt-5">
        <h2 class="text-center">Classes</h2>
        <div class="d-md-flex login mt-3">
          <div class="card" style="width: 400px">
            <img
              class="card-img-top"
              src="images/boxing.webp"
              alt="Card image"
              style="width: 100%"
            />
            <div class="card-body">
              <h4 class="card-title">HIIT Boxing</h4>
              <p class="card-text">
                Our HIIT Boxing class combines high-intensity exercises with pad
                work, creating a fun and functional workout that is sure to burn
                those calories! These classes are very easy to follow, with
                staff always on hand to assist all fitness levels.
              </p>

              <a href="classes.html" class="btn border">Explore HIIT Boxing</a>
            </div>
          </div>
          <br />
          <div class="card" style="width: 400px">
            <img
              class="card-img-top"
              src="images/yoga.jpeg"
              alt="Card image"
              style="width: 100%"
            />
            <div class="card-body">
              <h4 class="card-title">Yoga</h4>
              <p class="card-text">
                Yoga brings balance to the mind, body, and soul by using
                breathing techniques, exercise and meditation. A fantastic class
                for everyone!
              </p>
              <a href="classes.html" class="btn border">Explore Yoga</a>
            </div>
          </div>

          <div class="card" style="width: 400px">
            <img
              class="card-img-top"
              src="images/body-pump.jpeg"
              alt="Card image"
              style="width: 100%"
            />
            <div class="card-body">
              <h4 class="card-title">Body Pump</h4>
              <p class="card-text">
                The original barbell class that strengthens your entire body,
                this workout challenges all your major muscle groups by using
                the best weight-room exercises like squats, presses, lifts, and
                curls.
              </p>
              <a href="classes.html" class="btn border">Explore Body Pump</a>
            </div>
          </div>
          <div class="card" style="width: 400px">
            <img
              class="card-img-top"
              src="images/grind-traning.jpeg"
              alt="Card image"
              style="width: 100%"
            />
            <div class="card-body">
              <h4 class="card-title">Grid Training</h4>
              <p class="card-text">
                Energising music, high-tech equipment, and spacious floors. Find
                your place on the Grid where team work makes the dream work.
              </p>
              <a href="classes.html" class="btn border"
                >Explore Grid Training
              </a>
            </div>
          </div>
        </div>
      </div>
      <!-- End Classes section-->
      <!-- Start Packages section-->

      <div class="container classes">
        <h2 class="text-center">Packages</h2>
        <div class="row gutters">
          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
            <div class="pricing-plan">
              <div class="pricing-header">
                <h4 class="pricing-title">Full Access Membership</h4>
                <div class="pricing-cost">$35/week</div>
              </div>
              <ul class="pricing-features">
                <li>Unlimited gym access</li>
                <li>Group fitness classes included</li>
                <li>Personalized training consultation</li>
                <li>Nutritional guidance</li>
              </ul>
              <div class="pricing-footer">
                <a href="#" class="btn btn-primary btn-lg">Select Package</a>
              </div>
            </div>
          </div>
          <div class="col-xl-4 col-lg-4 col-md-6 col-sm-6">
            <div class="pricing-plan">
              <div class="pricing-header red">
                <h4 class="pricing-title">Fitness Class Pass</h4>
                <div class="pricing-cost">$45/week</div>
              </div>
              <ul class="pricing-features">
                <li>Unlimited access to group fitness classes</li>
                <li>Flexibility and variety in class selection</li>
                <li>Motivating instructors</li>
                <li>Join a vibrant fitness communityt</li>
              </ul>
              <div class="pricing-footer">
                <a href="#" class="btn btn-danger btn-lg">Select Package</a>
              </div>
            </div>
          </div>
          <div class="col-xl-4 col-lg-4 col-md-12 col-sm-12">
            <div class="pricing-plan">
              <div class="pricing-header secondary">
                <h4 class="pricing-title">Personal Training Package</h4>
                <div class="pricing-cost">$50/hr</div>
              </div>
              <ul class="pricing-features">
                <li>Personalized training sessions</li>
                <li>Accountability and progress tracking</li>
                <li>Form correction and injury prevention</li>
                <li>Expert guidance and knowledge</li>
              </ul>
              <div class="pricing-footer">
                <a href="#" class="btn btn-success btn-lg">Select Package</a>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- End Packages section-->
    </main>
    <!-- End main section-->
    <!-- Start footer section-->

    <footer>
      <!-- Social icons section-->

      <div class="container login bg mt-3">
        <div class="d-md-flex mt-4 justify-content-center">
          <h2>Follow Us On Social</h2>
          <a href="https://www.facebook.com/" class="ms-3">
            <i class="fa-brands fa-facebook fa-2xl"></i
          ></a>
          <a href="https://www.instagram.com/" class="ms-3"
            ><i class="fa-brands fa-instagram fa-2xl"></i
          ></a>
        </div>
        <a href="contact.html" class="btn border mt-4 learn-button"
          >Learn More</a
        >
      </div>
      <!-- End social icons section-->
      <!-- Footer links section-->

      <div class="container border mt-5">
        <ul class="list-unstyled">
          <li class="text-center mt-4"><a href="#">Back To Top</a></li>
        </ul>
        <hr />
        <div class="links">
          <ul
            class="list-unstyled list-group text-center list-group-horizontal-md justify-content-evenly"
          >
            <li>
              <a href="index.html">Home</a>
            </li>

            <li>
              <a href="membershipplan.html">Plan and Packages</a>
            </li>

            <li>
              <a href="trainer.html">Trainer</a>
            </li>
            <li>
              <a href="classes.html">Classes</a>
            </li>
            <li>
              <a href="contact.html">Contact Us</a>
            </li>
          </ul>
          <hr />
        </div>
        <!-- end Footer links section-->
        <!-- Privacy and copyright section-->

        <div class="p-3 mt-1">
          <ul
            class="list-unstyled list-group text-center list-group-horizontal-md justify-content-evenly"
          >
            <li><a href="#"> Privacy Policy</a></li>
            <li class="ms-5"><a href="#"> Terms and Condition of Use</a></li>
          </ul>
          <hr />
          <p class="text-center">
            Copyright © 1997 - 2023 Carlton Fitness LLC.
          </p>
        </div>
      </div>
      <!-- end Privacy and copyright section-->
    </footer>
    <!-- end footer section-->
  </body>
</html>
