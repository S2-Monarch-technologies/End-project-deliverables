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
    <!--start main section-->
    <main>
      <!-- Control the column width, and how they should appear on different devices -->
      <div class="row classes">
        <div class="col-sm-6">
          <img
            class="card-img-top"
            src="images/boxing.webp"
            alt="Card image"
            style="width: 100%"
          />
        </div>
        <div class="col-sm-6 class-col text-white">
          <h4 class="text-center">HIIT Boxing</h4>
          <p class="pt-3">
            Our HIIT Boxing class combines high-intensity exercises with pad
            work, creating a fun and functional workout that is sure to burn
            those calories! These classes are very easy to follow, with staff
            always on hand to assist all fitness levels.
          </p>
        </div>
      </div>
      <div class="row mt-2">
        <div class="col-sm-6 class-col text-white">
          <h4 class="text-center">Yoga</h4>
          <p class="pt-3">
            Yoga brings balance to the mind, body, and soul by using breathing
            techniques, exercise and meditation. A fantastic class for everyone!
          </p>
        </div>
        <div class="col-sm-6">
          <img
            class="card-img-top"
            src="images/yoga.jpeg"
            alt="Card image"
            style="width: 100%"
          />
        </div>
      </div>
      <div class="row mt-2">
        <div class="col-sm-6">
          <img
            class="card-img-top"
            src="images/body-pump.jpeg"
            alt="Card image"
            style="width: 100%"
          />
        </div>
        <div class="col-sm-6 class-col text-white">
          <h4 class="text-center">Body Pump</h4>
          <p class="pt-3">
            The original barbell class that strengthens your entire body, this
            workout challenges all your major muscle groups by using the best
            weight-room exercises like squats, presses, lifts, and curls.
          </p>
        </div>
      </div>
      <div class="row mt-2">
        <div class="col-sm-6 class-col text-white">
          <h4 class="text-center">Grind Traning</h4>
          <p class="pt-3">
            Energising music, high-tech equipment, and spacious floors. Find
            your place on the Grid where team work makes the dream work.
          </p>
        </div>
        <div class="col-sm-6">
          <img
            class="card-img-top"
            src="images/grind-traning.jpeg"
            alt="Card image"
            style="width: 100%"
          />
        </div>
      </div>
      <div class="container mt-5">
        <div class="w-95 w-md-75 w-lg-60 w-xl-55 mx-auto mb-6 text-center">
          <div class="subtitle alt-font"><h2>Timetable</h2></div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="schedule-table">
              <table class="table bg-white">
                <thead>
                  <tr>
                    <th>Routine</th>
                    <th>10 am</th>
                    <th>11 am</th>
                    <th>03 pm</th>
                    <th>05 pm</th>
                    <th class="last">07 pm</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="day">Sunday</td>
                    <td class="active">
                      <h4>HIIT Boxing</h4>
                      <p>10 am - 11 am</p>
                      <div class="hover">
                        <h4>HIIT Boxin</h4>
                        <p>10 am - 11 am</p>
                        <span>Bishow Biswakarma</span>
                      </div>
                    </td>
                    <td></td>
                    <td class="active">
                      <h4>Yoga</h4>
                      <p>03 pm - 04 pm</p>
                      <div class="hover">
                        <h4>Yoga</h4>
                        <p>03 pm - 04 pm</p>
                        <span>Noami Deller</span>
                      </div>
                    </td>
                    <td class="active">
                      <h4>Body Pump</h4>
                      <p>05 pm - 06 pm</p>
                      <div class="hover">
                        <h4>Body Pump</h4>
                        <p>05 pm - 046am</p>
                        <span>Meghraj Woli</span>
                      </div>
                    </td>
                    <td></td>
                  </tr>
                  <tr>
                    <td class="day">Monday</td>
                    <td></td>
                    <td class="active">
                      <h4>Grind Traning</h4>
                      <p>11 am - 12 pm</p>
                      <div class="hover">
                        <h4>Grind Traning</h4>
                        <p>11 am - 12 pm</p>
                        <span>Dinesh BC</span>
                      </div>
                    </td>
                    <td class="active">
                      <h4>HIIT Boxing</h4>
                      <p>03 pm - 05 pm</p>
                      <div class="hover">
                        <h4>HIIT Boxing</h4>
                        <p>03 pm - 05 pm</p>
                        <span>Bishow Biswakarma</span>
                      </div>
                    </td>
                    <td></td>
                    <td class="active">
                      <h4>Body Pump</h4>
                      <p>07 pm - 08 pm</p>
                      <div class="hover">
                        <h4>Body Pump</h4>
                        <p>07 pm - 08 pm</p>
                        <span>Meghraj Woli</span>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td class="day">Tuesday</td>
                    <td class="active">
                      <h4>Yoga</h4>
                      <p>10 am - 11 am</p>
                      <div class="hover">
                        <h4>Yoga</h4>
                        <p>10 am - 11 am</p>
                        <span>Noami Deller</span>
                      </div>
                    </td>
                    <td></td>
                    <td></td>
                    <td class="active">
                      <h4>Grind Traning</h4>
                      <p>05 pm - 06 pm</p>
                      <div class="hover">
                        <h4>Grind Traning</h4>
                        <p>05 pm - 06 pm</p>
                        <span>Dinesh BC</span>
                      </div>
                    </td>
                    <td class="active">
                      <h4>HIIT Boxing</h4>
                      <p>07 pm - 08 pm</p>
                      <div class="hover">
                        <h4>HIIT Boxing</h4>
                        <p>07 pm - 08 pm</p>
                        <span>Bishow Biswakarma</span>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td class="day">Wednesday</td>
                    <td class="active">
                      <h4>HIIT Boxing</h4>
                      <p>10 am - 12 pm</p>
                      <div class="hover">
                        <h4>HIIT Boxing</h4>
                        <p>10 am - 12 pm</p>
                        <span>Bishow Biswakarma</span>
                      </div>
                    </td>
                    <td></td>
                    <td class="active">
                      <h4>Grind Traning</h4>
                      <p>03 pm - 05 pm</p>
                      <div class="hover">
                        <h4>Grind Traning</h4>
                        <p>03 pm - 05 pm</p>
                        <span>Dinesh BC</span>
                      </div>
                    </td>
                    <td></td>
                    <td class="active">
                      <h4>Yoga</h4>
                      <p>07 pm - 08 pm</p>
                      <div class="hover">
                        <h4>Yoga</h4>
                        <p>07 pm - 08 pm</p>
                        <span>Noami Deller</span>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td class="day">Thursday</td>
                    <td></td>
                    <td class="active">
                      <h4>Body Pump</h4>
                      <p>11 am - 12 pm</p>
                      <div class="hover">
                        <h4>Body Pump</h4>
                        <p>1 am - 12 pm</p>
                        <span>Meghraj Woli</span>
                      </div>
                    </td>
                    <td></td>
                    <td class="active">
                      <h4>Yoga</h4>
                      <p>05 pm - 06 pm</p>
                      <div class="hover">
                        <h4>Yoga</h4>
                        <p>05 pm - 06 pm</p>
                        <span>Noami Deller</span>
                      </div>
                    </td>
                    <td></td>
                  </tr>
                  <tr>
                    <td class="day">Friday</td>
                    <td class="active">
                      <h4>Grind Traning</h4>
                      <p>10 am - 11 am</p>
                      <div class="hover">
                        <h4>Grind Traning</h4>
                        <p>10 am - 11 am</p>
                        <span>Dinesh BC</span>
                      </div>
                    </td>
                    <td></td>
                    <td class="active">
                      <h4>HIIT Boxing</h4>
                      <p>03 pm - 05 pm</p>
                      <div class="hover">
                        <h4>HIIT Boxing</h4>
                        <p>03 pm - 05 pm</p>
                        <span>Bishow Biswakarma</span>
                      </div>
                    </td>
                    <td></td>
                    <td class="active">
                      <h4>Body Pump</h4>
                      <p>07 pm - 08 pm</p>
                      <div class="hover">
                        <h4>Body Pump</h4>
                        <p>07 pm - 08 pm</p>
                        <span>Meghraj Woli</span>
                      </div>
                    </td>
                  </tr>
                  <tr>
                    <td class="day">Satarday</td>
                    <td></td>
                    <td></td>
                    <td class="active">
                      <h4>Grind Traning</h4>
                      <p>03 pm - 04 pm</p>
                      <div class="hover">
                        <h4>Grind Traning</h4>
                        <p>03 pm - 04 pm</p>
                        <span>Dinesh BC</span>
                      </div>
                    </td>
                    <td class="active">
                      <h4>Yoga</h4>
                      <p>05 pm - 06 pm</p>
                      <div class="hover">
                        <h4>Yoga</h4>
                        <p>05 pm - 06 pm</p>
                        <span>Noami Deller</span>
                      </div>
                    </td>
                    <td></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>
    </main>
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
