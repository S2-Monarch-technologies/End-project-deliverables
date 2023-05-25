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
              ><span class="ms-1">Trainer</span>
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
          <a class="nav-link" href="member.html">
            <i class="bi bi-people-fill"></i>
            Member
          </a>
        </li>

        <li class="nav-item pt-4">
          <a class="nav-link" href="schedule.html">
            <i class="bi bi-calendar3"></i>
            Class Schedule
          </a>
        </li>

        <li class="nav-item pt-4">
          <a class="nav-link" href="schedule.html">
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

      <div class="container mt-4">
        <div class="row">
          <div class="col-md-4 col-xl-3">
            <div class="card bg-c-blue order-card">
              <div class="card-block">
                <h6 class="m-b-20">Total Client</h6>
                <h2 class="text-right">
                  <i class="fa-solid fa-users"></i><span>20</span>
                </h2>
                <p class="m-b-0">Total Client<span class="f-right">20</span></p>
              </div>
            </div>
          </div>

          <div class="col-md-4 col-xl-3">
            <div class="card bg-c-green order-card">
              <div class="card-block">
                <h6 class="m-b-20">Active Clients</h6>
                <h2 class="text-right">
                  <i class="fa-solid fa-users"></i><span>15</span>
                </h2>
                <p class="m-b-0">
                  Active clients<span class="f-right">15</span>
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-4 col-xl-3">
            <div class="card bg-c-yellow order-card">
              <div class="card-block">
                <h6 class="m-b-20">Pending Payments</h6>
                <h2 class="text-right">
                  <i class="fa-solid fa-file-invoice-dollar"></i><span>5</span>
                </h2>
                <p class="m-b-0">
                  Pending Payments<span class="f-right">5</span>
                </p>
              </div>
            </div>
          </div>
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
                    <th>Member name</th>
                    <th>Amount</th>
                    <th>Payment status</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td>1</td>
                    <td>Yoga</td>

                    <td>25/05/2023</td>
                    <td>Bishal</td>
                    <td>$55</td>
                    <td>
                      <span class="badge badge-boxed badge-soft-warning"
                        >pending</span
                      >
                    </td>
                  </tr>
                  <tr>
                    <td>2</td>
                    <td>Yoga</td>

                    <td>25/05/2023</td>
                    <td>Bishal</td>
                    <td>$55</td>
                    <td>
                      <span class="badge badge-boxed badge-soft-primary"
                        >success</span
                      >
                    </td>
                  </tr>
                  <tr>
                    <td>3</td>
                    <td>Yoga</td>

                    <td>25/05/2023</td>
                    <td>Bishal</td>
                    <td>$55</td>
                    <td>
                      <span class="badge badge-boxed badge-soft-primary"
                        >success</span
                      >
                    </td>
                  </tr>
                  <tr>
                    <td>4</td>
                    <td>Yoga</td>

                    <td>25/05/2023</td>
                    <td>Ram BK</td>
                    <td>$55</td>
                    <td>
                      <span class="badge badge-boxed badge-soft-warning"
                        >pending</span
                      >
                    </td>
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
