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
      <div class="container mt-5">
        <h1 class="text-center">Staff Details</h1>
        <div class="row mt-4">
          <div class="col-md-12">
            <div class="d-flex justify-content-end mb-3">
              <button
                class="btn btn-primary"
                data-bs-toggle="modal"
                data-bs-target="#addMemberModal"
              >
                Add Staff
              </button>
            </div>
            <table class="table border">
              <thead>
                <tr>
                  <th>Staff ID</th>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Address</th>
                  <th>Phone No</th>

                  <th>Actions</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>1</td>

                  <td>Bishal Kunwar</td>
                  <td>bishal123@gmail.com</td>
                  <td>2/29 russell st sthrathfield NSW 2135</td>
                  <td>0433610555</td>

                  <td>
                    <button
                      class="btn btn-sm btn-primary"
                      data-bs-toggle="modal"
                      data-bs-target="#viewMemberModal"
                    >
                      View
                    </button>
                    <button
                      class="btn btn-sm btn-warning"
                      data-bs-toggle="modal"
                      data-bs-target="#editMemberModal"
                    >
                      Edit
                    </button>
                    <button
                      class="btn btn-sm btn-danger"
                      data-bs-toggle="modal"
                      data-bs-target="#deleteMemberModal"
                    >
                      Delete
                    </button>
                  </td>
                </tr>
                <tr>
                  <td>2</td>

                  <td>Aakriti BC</td>
                  <td>aakriti20@gmail.com</td>
                  <td>11 swan ave st sthrathfield NSW 2135</td>
                  <td>0433610777</td>

                  <td>
                    <button
                      class="btn btn-sm btn-primary"
                      data-bs-toggle="modal"
                      data-bs-target="#viewMemberModal"
                    >
                      View
                    </button>
                    <button
                      class="btn btn-sm btn-warning"
                      data-bs-toggle="modal"
                      data-bs-target="#editMemberModal"
                    >
                      Edit
                    </button>
                    <button
                      class="btn btn-sm btn-danger"
                      data-bs-toggle="modal"
                      data-bs-target="#deleteMemberModal"
                    >
                      Delete
                    </button>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Add staff Modal -->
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
              <h5 class="modal-title text-black" id="addMemberModalLabel">
                Add Staff Details
              </h5>
              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
                aria-label="Close"
              ></button>
            </div>
            <div class="modal-body">
              <!-- Add staff form goes here -->
              <form class="mb-3">
                <h2 class="text-center">Staff Form</h2>
                <div class="row d-block d-md-flex">
                  <div class="col">
                    <input
                      type="text"
                      class="form-control"
                      placeholder="Enter name"
                      name="name"
                    />
                  </div>
                  <div class="col mt-2">
                    <input
                      type="text"
                      class="form-control"
                      placeholder="Enter email "
                      name="email"
                    />
                  </div>
                </div>
                <div class="row d-block d-md-flex mt-3">
                  <div class="col mt-2">
                    <input
                      type="text"
                      class="form-control"
                      placeholder="Enter phone no"
                      name="Phone No"
                    />
                  </div>
                </div>
                <div class="row d-block d-md-flex mt-3">
                  <div class="col">
                    <input
                      type="text"
                      class="form-control"
                      placeholder="Enter address"
                      name="address"
                    />
                  </div>
                </div>
              </form>
            </div>
            <div class="modal-footer">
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

      <!-- View Staff Modal -->
      <div
        class="modal fade"
        id="viewMemberModal"
        tabindex="-1"
        aria-labelledby="viewMemberModalLabel"
        aria-hidden="true"
      >
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title text-black" id="viewMemberModalLabel">
                View Staff
              </h5>
              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
                aria-label="Close"
              ></button>
            </div>
            <div class="modal-body">
              <!-- Staff details display goes here -->
            </div>
            <div class="modal-footer">
              <button
                type="button"
                class="btn btn-secondary"
                data-bs-dismiss="modal"
              >
                Close
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Edit Staff Modal -->
      <div
        class="modal fade"
        id="editMemberModal"
        tabindex="-1"
        aria-labelledby="editMemberModalLabel"
        aria-hidden="true"
      >
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title text-black" id="editMemberModalLabel">
                Edit Staff
              </h5>
              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
                aria-label="Close"
              ></button>
            </div>
            <div class="modal-body">
              <!-- Edit Staff form goes here -->
            </div>
            <div class="modal-footer">
              <button
                type="button"
                class="btn btn-secondary"
                data-bs-dismiss="modal"
              >
                Cancel
              </button>
              <button type="button" class="btn btn-primary">
                Save Changes
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Delete staff Modal -->
      <div
        class="modal fade"
        id="deleteMemberModal"
        tabindex="-1"
        aria-labelledby="deleteMemberModalLabel"
        aria-hidden="true"
      >
        <div class="modal-dialog">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title text-black" id="deleteMemberModalLabel">
                Delete Staff
              </h5>
              <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
                aria-label="Close"
              ></button>
            </div>
            <div class="modal-body">
              <p>Are you sure you want to delete this staff?</p>
            </div>
            <div class="modal-footer">
              <button
                type="button"
                class="btn btn-secondary"
                data-bs-dismiss="modal"
              >
                No
              </button>
              <button type="button" class="btn btn-danger">Yes, Delete</button>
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
