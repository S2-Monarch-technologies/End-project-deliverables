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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- customized CSS-->
    <link rel="stylesheet" href="style.css" />
    <script
      src="https://kit.fontawesome.com/c9d372f5b0.js"
      crossorigin="anonymous"
    ></script>
  </head>

  <body>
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
    <footer>
      <div class="container-fluid login bg mt-3">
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
      <div class="container-fluid border mt-5">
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
    </footer>
  </body>
</html>
