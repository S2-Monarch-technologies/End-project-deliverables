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
              ><span class="ms-1">Admin</span>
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
          <a class="nav-link" href="trainer.html">
            <i class="bi bi-people-fill"></i>
            Trainer
          </a>
        </li>
        <li class="nav-item pt-4">
          <a class="nav-link" href="staff.html">
            <i class="bi bi-people-fill"></i>
            Staff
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
            <i class="bi bi-border-width"></i>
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
      <!-- dashboard content -->

      <div class="container mt-4">
        <div class="row">
          <div class="col-md-4 col-xl-3">
            <div class="card bg-c-blue order-card">
              <div class="card-block">
                <h6 class="m-b-20">Total Members</h6>
                <h2 class="text-right">
                  <i class="fa-solid fa-users"></i><span>500</span>
                </h2>
                <p class="m-b-0">
                  Total Members<span class="f-right">500</span>
                </p>
              </div>
            </div>
          </div>

          <div class="col-md-4 col-xl-3">
            <div class="card bg-c-green order-card">
              <div class="card-block">
                <h6 class="m-b-20">Active Members</h6>
                <h2 class="text-right">
                  <i class="fa-solid fa-users"></i><span>300</span>
                </h2>
                <p class="m-b-0">
                  Active members<span class="f-right">300</span>
                </p>
              </div>
            </div>
          </div>

          <div class="col-md-4 col-xl-3">
            <div class="card bg-c-yellow order-card">
              <div class="card-block">
                <h6 class="m-b-20">Available Plans</h6>
                <h2 class="text-right">
                  <i class="bi bi-border-width"></i><span>3</span>
                </h2>
                <p class="m-b-0">Plans<span class="f-right">3</span></p>
              </div>
            </div>
          </div>

          <div class="col-md-4 col-xl-3">
            <div class="card bg-c-pink order-card">
              <div class="card-block">
                <h6 class="m-b-20">Available Packages</h6>
                <h2 class="text-right">
                  <i class="bi bi-layout-text-sidebar-reverse"></i
                  ><span>3</span>
                </h2>
                <p class="m-b-0">Packages<span class="f-right">3</span></p>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="container mt-5">
        <h1 class="text-center">Attendance Overview</h1>
        <div class="row mt-4">
          <div class="col-md-4 col-xl-3">
            <div class="card bg-c-blue order-card">
              <div class="card-block">
                <h6 class="m-b-20">Total Attendance</h6>
                <h2 class="text-right">
                  <i class="fa-solid fa-users"></i><span>500</span>
                </h2>
                <p class="m-b-0">
                  Total Attendance<span class="f-right">500</span>
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-4 col-xl-3">
            <div class="card bg-c-green order-card">
              <div class="card-block">
                <h6 class="m-b-20">Class Attendance Rate</h6>
                <h2 class="text-right">
                  <i class="fa-solid fa-users"></i><span>78%</span>
                </h2>
                <p class="m-b-0">
                  Class Attendance Rate<span class="f-right">78%</span>
                </p>
              </div>
            </div>
          </div>
          <div class="col-md-4 col-xl-3">
            <div class="card bg-c-yellow order-card">
              <div class="card-block">
                <h6 class="m-b-20">Member Check-ins</h6>
                <h2 class="text-right">
                  <i class="fa-solid fa-users"></i><span>400</span>
                </h2>
                <p class="m-b-0">
                  Class Attendance Rate<span class="f-right">400</span>
                </p>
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
