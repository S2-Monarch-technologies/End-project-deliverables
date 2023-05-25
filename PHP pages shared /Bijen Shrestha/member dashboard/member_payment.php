<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Gym Management Admin Dashboard</title>
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css"
    />
    <link rel="stylesheet" href="style.css" />
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
      integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"
    />
  </head>
  <body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-danger fixed-top">
      <div class="container">
        <!-- Logo -->
        <a class="navbar-brand" href="#">
          <img
            src="images/Carlton-logo.png"
            alt="Logo"
            width="30"
            height="30"
            class="d-inline-block align-text-top"
          />
          Carlton Fitness
        </a>
        <button
          class="navbar-toggler d-block"
          type="button"
          onclick="toggleSidebar()"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <!-- Search Bar -->
        <form class="d-flex ms-auto">
          <input
            class="form-control me-2"
            type="search"
            placeholder="Search"
            aria-label="Search"
          />
          <button class="btn btn-primary" type="submit">Search</button>
        </form>

        <!-- User Icon -->
        <ul class="navbar-nav mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link text-white" href="#">
              <span><i class="bi bi-person-fill"></i></span
              ><span class="ms-1">Member</span>
            </a>
          </li>
        </ul>
      </div>
    </nav>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
      <ul class="nav flex-column">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="index.html">
            <i class="fa fa-qrcode"></i>
            Dashboard
          </a>
        </li>
        <li class="nav-item pt-4">
          <a class="nav-link" href="trainer.html">
            <i class="bi bi-people-fill"></i>
            Trainer
          </a>
        </li>

        <li class="nav-item pt-4">
          <a class="nav-link" href="schedule.html">
            <i class="bi bi-calendar3"></i>
            Class Schedule
          </a>
        </li>
        <li class="nav-item pt-4">
          <a class="nav-link" href="plan.html">
            <i class="bi bi-layout-text-sidebar-reverse"></i>
            Plan
          </a>
        </li>
        <li class="nav-item pt-4">
          <a class="nav-link" href="package.html">
            <i class="bi bi-layout-text-sidebar-reverse"></i>
            Package
          </a>
        </li>
        <li class="nav-item pt-4">
          <a class="nav-link" href="session.html">
            <i class="bi bi-calendar3"></i>
            Session
          </a>
        </li>
        <li class="nav-item pt-4">
          <a class="nav-link" href="payment.html">
            <i class="fa-solid fa-file-invoice-dollar"></i>
            Payment
          </a>
        </li>
        <li class="nav-item pt-4">
          <a class="nav-link" href="#">
            <i class="fa-solid fa-right-from-bracket"></i>
            Log Out
          </a>
        </li>
      </ul>
    </div>

    <!-- Content -->
    <div class="content">
      <!--  dashboard content -->

      
          
          <!-- Upcoming Session List -->
          <div class="container mt-4">
            <h3>Upcoming Sessions</h3>
            <div class="table-responsive">
              <table class="table table-hover mb-0">
                <thead>
                  <tr class="align-self-center">
                    <th>Session ID</th>
                    <th>Session name</th>
                    <th>Date</th>
                    <th>Trainer name</th>
                    <th>Amount</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>1</td>
                    <td>Push Day 1</td>

                    <td>25/05/2023</td>
                    <td>Bishal</td>
                    <td>$55</td>
                  </tr>
                  <tr>
                    <td>2</td>
                    <td>Yoga</td>

                    <td>25/05/2023</td>
                    <td>Bishal</td>
                    <td>$55</td>
                  </tr>
                  <tr>
                    <td>3</td>
                    <td>Yoga</td>

                    <td>25/05/2023</td>
                    <td>Bishal</td>
                    <td>$55</td>
                  </tr>
                  <tr>
                    <td>4</td>
                    <td>Yoga</td>

                    <td>25/05/2023</td>
                    <td>Ram BK</td>
                    <td>$55</td>
                  </tr>
                </tbody>
              </table>
              <div class="pt-3 border-top text-right">
                <a href="#" class="text-primary"
                  >View all <i class="mdi mdi-arrow-right"></i
                ></a>
              </div>
            </div>
          </div>
        </div>
      </div>
       <div class="container mt-4">
        <div class="row">
          <div class="col-xl-12">
            <div class="card">
              <div class="card-body">
                <h5 class="header-title pb-3 mt-0">Payments Details</h5>
                <div class="table-responsive">
                  <table class="table table-hover mb-0">
                    <thead>
                      <tr class="align-self-center">
                        <th>Payment ID</th>
                        
                        <th>Amount</th>
                        <th>Paid date</th>
                        <th>Payment Method</th>
                      </tr>
                    </thead>
                    <tbody>
                      <tr>
                        <td>1</td>
                        

                        <td>$55</td>
                        <td>01/01/2023</td>
                        <td>Card</td>
                      </tr>
                      <tr>
                        <td>2</td>
                       
                        <td>$55</td>
                        <td>01/01/2023</td>
                        <td>Card</td>
                      </tr>
                      <tr>
                        <td>3</td>
                        
                        <td>$55</td>
                        <td>01/01/2023</td>
                        <td>Card</td>
                      </tr>
                      <tr>
                        <td>4</td>
                        
                        <td>$55</td>
                        <td>01/01/2023</td>
                        <td>Card</td>
                      </tr>
                      <tr>
                        <td>5</td>
                        
                        <td>$55</td>
                        <td>01/01/2023</td>
                        <td>Card</td>
                      </tr>
                      <tr>
                        <td>6</td>
                        
                        <td>$55</td>
                        <td>01/01/2023</td>
                        <td>Card</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
                <!--end table-responsive-->
                <div class="pt-3 border-top text-right">
                  <a href="#" class="text-primary"
                    >View all <i class="mdi mdi-arrow-right"></i
                  ></a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
      function toggleSidebar() {
        const sidebar = document.getElementById("sidebar");
        sidebar.classList.toggle("active");
      }
    </script>
  </body>
</html>
