<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
	  <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Carltron Fitness</title>
 <!-- Bootstrap CSS -->
  
	
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
  <!-- customized CSS-->
  <link rel="stylesheet" href="style.css">
	<script src="https://kit.fontawesome.com/c9d372f5b0.js" crossorigin="anonymous"></script>
</head>

<body>
	
	<main>
		<div class="container-fluid d-flex justify-content-center mb-4 mt-5">
		<a href="#" class="logo-gym navbar-brand mb-0 h1">
		<img class="logo d-inline-block  rounded-circle" src="images/Carlton-logo.png" alt="logo of gym">
	       Carlton Gym</a>
		</div>
	    <div class="container border login-page">
		
		<form class="mb-3">
			<h2 class="text-center">Registration Form</h2>
  <div class="row d-block  d-md-flex">
    <div class="col">
      <input type="text" class="form-control" placeholder="Enter name" name="name">
    </div>
    <div class="col mt-2">
      <input type="text" class="form-control" placeholder="Enter email " name="email">
    </div>
  </div>
			<div class="row d-block  d-md-flex mt-3">
    <div class="col">
      <input type="password" class="form-control" placeholder="Enter password" name="pswd">
    </div>
    <div class="col mt-2">
      <input type="text" class="form-control" placeholder="Enter phone no" name="Phone No">
    </div>
  </div>
			<div class="row d-block  d-md-flex mt-3">
    <div class="col">
      <input type="text" class="form-control" placeholder="Enter address" name="address">
    </div>
    <div class="col mt-2">
      <input type="date" class="form-control" placeholder="Enter Date of Birth" name="Date of Birth">
    </div>
  </div>
		<div class="row d-block  d-md-flex mt-3">	
    <div class="col">
      <label for="gender">Gender:</label>
  <select name="gender">
    <option value="">Please select one…</option>
    <option value="female">Female</option>
    <option value="male">Male</option>
    <option value="non-binary">Non-Binary</option>
    <option value="other">Other</option>
    <option value="Prefer not to answer">Perfer not to Answer</option>
  </select>
    </div>
    <div class="col">
      <label for="subscription">Subscription:</label>
  <select name="subscription">
    <option value="">Please select one…</option>
    <option value="female">Classic</option>
    <option value="male">Platinum</option>
    <option value="non-binary">Cancel</option>
    
  </select>
    </div>
			</div>
		<div class="row d-block  d-md-flex mt-3">	
    <div class="col">
      <label for="membership">Membership Type:</label>
  <select name="membership">
    <option value="">Please select one…</option>
    <option value="female">Classic</option>
    <option value="male">Platinum</option>
    <option value="non-binary">Cancel</option>
    
  </select>
			</div>
    
  </div>
			 <div class="login mt-3">
			<a href="registration.html" class="btn border">Cancel</a>
				 <a href="payment.html" class="btn border">Continue For Payment</a>
			
		 
		</div>
</form>
		
		
		</div>
	
	
	</main>
	<footer class="container-fluid">
		
		<div class="container-fluid border  mt-5">
			

			<div class="links">
	<ul class="list-unstyled list-group text-center list-group-horizontal-md justify-content-evenly">
		<li>
			<a href="index.html">Home</a>
						

		</li>
		
		<li>
			<a href="membershipplan.html">Plan and Packages</a>
						

		</li>
		
		<li >
			<a href="trainer.html" >Trainer</a>
						

		</li>
		<li>
			<a href="classes.html">Classes</a>
						

		</li>
		<li>
			<a href="contact.html">Contact Us</a>
						

		</li>
		</ul>
				<hr>
		</div>
			<div class=" p-3  mt-1">
				<ul class="list-unstyled list-group text-center list-group-horizontal-md justify-content-evenly">
				<li> <a href="#"> Privacy Policy</a></li>
				<li class=""><a href="#"> Terms and Condition of Use</a></li>
				</ul>
				<hr>
				<p class="text-center">Copyright © 1997 - 2023 Carlton Fitness LLC.</p>
    </div>
		</div>
	</footer>
	</body>
</html>
