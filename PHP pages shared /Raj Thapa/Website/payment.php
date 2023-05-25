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
    <main>
      <div class="container">
        <h1 class="h3 text-center mb-3">Payment</h1>
        <div class="row">
          <!-- Left -->
          <div class="col-lg-9">
            <div class="accordion" id="accordionPayment">
              <!-- Credit card -->
              <div class="accordion-item mb-3">
                <h1
                  class="h5 px-4 py-3 accordion-header d-flex justify-content-between align-items-center"
                >
                  <div
                    class="form-check w-100 collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapseCC"
                    aria-expanded="false"
                  >
                    <input
                      class="form-check-input"
                      type="radio"
                      name="payment"
                      id="payment1"
                    />
                    <label class="form-check-label pt-1" for="payment1">
                      Credit Card
                    </label>
                  </div>
                </h2>
                <div
                  id="collapseCC"
                  class="accordion-collapse collapse show"
                  data-bs-parent="#accordionPayment"
                  style=""
                >
                  <div class="accordion-body">
                    <div class="mb-3">
                      <label class="form-label">Card Number</label>
                      <input type="text" class="form-control" placeholder="" />
                    </div>
                    <div class="row">
                      <div class="col-lg-6">
                        <div class="mb-3">
                          <label class="form-label">Name on card</label>
                          <input
                            type="text"
                            class="form-control"
                            placeholder=""
                          />
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="mb-3">
                          <label class="form-label">Expiry date</label>
                          <input
                            type="text"
                            class="form-control"
                            placeholder="MM/YY"
                          />
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="mb-3">
                          <label class="form-label">CVV Code</label>
                          <input type="password" class="form-control" />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
              <!-- bank account -->
              <div class="accordion-item mb-3 border">
                <h2
                  class="h5 px-4 py-3 accordion-header d-flex justify-content-between align-items-center"
                >
                  <div
                    class="form-check w-100 collapsed"
                    data-bs-toggle="collapse"
                    data-bs-target="#collapsePP"
                    aria-expanded="false"
                  >
                    <input
                      class="form-check-input"
                      type="radio"
                      name="payment"
                      id="payment2"
                    />
                    <label class="form-check-label pt-1" for="payment2">
                      Bank Account
                    </label>
                  </div>
                </h2>
                <div
                  id="collapsePP"
                  class="accordion-collapse collapse"
                  data-bs-parent="#accordionPayment"
                  style=""
                >
                  <div class="accordion-body">
                    <div class="mb-3">
                      <label class="form-label">Bank Name</label>
                      <input type="text" class="form-control" placeholder="" />
                    </div>
                    <div class="row">
                      <div class="col-lg-6">
                        <div class="mb-3">
                          <label class="form-label">Account Name</label>
                          <input
                            type="text"
                            class="form-control"
                            placeholder=""
                          />
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="mb-3">
                          <label class="form-label">Account Number</label>
                          <input
                            type="text"
                            class="form-control"
                            placeholder=""
                          />
                        </div>
                      </div>
                      <div class="col-lg-3">
                        <div class="mb-3">
                          <label class="form-label">BSB</label>
                          <input type="text" class="form-control" />
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <!-- Right -->
          <div class="col-lg-3">
            <div class="card position-sticky top-0">
              <div class="p-3 bg-light bg-opacity-10">
                <h6 class="card-title mb-3">Order Summary</h6>
                <div class="d-flex justify-content-between mb-1 small">
                  <span>Subtotal</span> <span>$214.50</span>
                </div>

                <hr />
                <div class="d-flex justify-content-between mb-4 small">
                  <span>TOTAL</span> <strong class="text-dark">$214.50</strong>
                </div>
                <div class="form-check mb-1 small">
                  <input
                    class="form-check-input"
                    type="checkbox"
                    value=""
                    id="tnc"
                  />
                  <label class="form-check-label" for="tnc">
                    I agree to the <a href="#">terms and conditions</a>
                  </label>
                </div>
                <div class="form-check mb-3 small">
                  <input
                    class="form-check-input"
                    type="checkbox"
                    value=""
                    id="subscribe"
                  />
                  <label class="form-check-label" for="subscribe">
                    Get emails about product updates and events. If you change
                    your mind, you can unsubscribe at any time.
                    <a href="#">Privacy Policy</a>
                  </label>
                </div>
                <button class="btn btn-primary w-100 mt-2">
                  Make a Payment
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
    <footer class="container-fluid">
      <div class="container-fluid border mt-5">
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
            <li><a href="#"> Terms and Condition of Use</a></li>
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
