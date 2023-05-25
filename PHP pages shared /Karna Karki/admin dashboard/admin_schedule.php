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
      <!-- Add your dashboard content here -->
      <h1 class="text-center">Welcome to the Gym Management Admin Dashboard</h1>

      <div class="container mt-5">
        <div class="w-95 w-md-75 w-lg-60 w-xl-55 mx-auto mb-6 text-center">
          <div class="subtitle alt-font"><h2>Timetable</h2></div>
        </div>
        <div class="row">
          <div class="col-md-12">
            <div class="schedule-table">
              <div class="col-md-12">
                <div class="d-flex justify-content-end mb-3">
                  <button
                    class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#addMemberModal"
                  >
                    Add class
                  </button>
                </div>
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
    </div>
    <!-- Add Member Modal -->
    <div
    class="modal fade"
    id="addMemberModal"
    tabindex="-1"
    aria-labelledby="addMemberModalLabel"
    aria-hidden="true"
  >
    <div class="modal-dialog">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title text-black" id="addMemberModalLabel">Add class details</h5>
          <button
            type="button"
            class="btn-close"
            data-bs-dismiss="modal"
            aria-label="Close"
          ></button>
        </div>
        <div class="modal-body">
          <!-- Add member form goes here -->
          <form class="mb-3">
            <h2 class="text-center">New Class </h2>
        <div class="row d-block  d-md-flex">
          <div class="col">
            <input type="text" class="form-control" placeholder="Enter name" name="name">
          </div>
          <div class="col mt-2">
            <input type="text" class="form-control" placeholder="Enter Day OF Week " name="day">
          </div>
        </div>
            <div class="row d-block  d-md-flex mt-3">
          <div class="col">
            <input type="text" class="form-control" placeholder="Enter time start" name="time start">
          </div>
          <div class="col mt-2">
            <input type="text" class="form-control" placeholder="Enter Time End" name="Time End">
          </div>
        </div>
            <div class="row d-block  d-md-flex mt-3">
          <div class="col">
            <input type="text" class="form-control" placeholder="Enter Trainer name"  name="Trainer name">
          </div>
          
            </div>
          
        
</div>
</form>
</div>
<div class="modal-footer bg-white">
<button
type="button"
class="btn btn-secondary"
data-bs-dismiss="modal"
>
Close
</button>
<button type="button" class="btn btn-primary">Save</button>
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
