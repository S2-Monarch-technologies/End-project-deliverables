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
      <h2 class="text-center mb-4">Contact Us</h2>
      <div class="row justify-content-center">
        <div class="col-lg-6">
          <form action="#" method="POST">
            <div class="mb-3">
              <label for="name" class="form-label">Name</label>
              <input
                type="text"
                class="form-control"
                id="name"
                name="name"
                required
              />
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Email</label>
              <input
                type="email"
                class="form-control"
                id="email"
                name="email"
                required
              />
            </div>
            <div class="mb-3">
              <label for="message" class="form-label">Message</label>
              <textarea
                class="form-control"
                id="message"
                name="message"
                rows="5"
                required
              ></textarea>
            </div>
            <button type="submit" class="btn btn-primary">Submit</button>
          </form>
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
