<!doctype html>
<html lang="en">

<head>
	<title>Login 05</title>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link href="https://fonts.googleapis.com/css?family=Lato:300,400,700&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css">
	<link rel="stylesheet" href="<?php echo base_url() . 'css/style.css' ?>">

	<style>
	
		
	</style>
</head>

<body>
	<section class="ftco-section">
		<div class="container">
			<div class="row justify-content-center">
				<div class="col-md-6 text-center mb-5">
					<h2 class="heading-section">Login #05</h2>
				</div>
			</div>
			<div class="row justify-content-center">
				<div class="col-md-7 col-lg-5">
					<div class="wrap">
						<div class="img" style="background-image: url(<?php echo base_url() . 'image/bg-1.jpg' ?>);"></div>
						<div class="login-wrap p-4 p-md-5">
							<div class="d-flex">
								<div class="w-100">
									<h3 class="mb-4">Sign In</h3>
								</div>
								<div class="w-100">
									<p class="social-media d-flex justify-content-end">
										<a href="#" class="social-icon d-flex align-items-center justify-content-center"><span class="fa fa-facebook"></span></a>
										<a href="#" class="social-icon d-flex align-items-center justify-content-center"><span class="fa fa-twitter"></span></a>
									</p>
								</div>
							</div>

							
							<?php if($error=$this->session->flashdata('Login_failed')){ ?>
    <div class="row">
        <div class="col-lg-12">
            <div class="alert alert-danger">
                <?php   echo $error  ?>
            </div>
        </div>
    </div>
<?php }  ?>
							<form class="signin-form" method="post">
								<div class="form-group mt-3">
									<input type="text" class="form-control" name="email" required>
									<label class="form-control-placeholder" for="username">Username</label>
								</div>
								<div class="form-group">
									<input id="password-field" type="password" class="form-control" name="password" required>
									<label class="form-control-placeholder" for="password">Password</label>
									<span toggle="#password-field" class="fa fa-fw fa-eye field-icon toggle-password"></span>
								</div>
								<div class="form-group">
									<input type="submit" value="Sign In" lass="form-control btn btn-primary rounded submit px-3" name="submit">
									<!-- <button type="submit" class="form-control btn btn-primary rounded submit px-3" name="submit">Sign In</button> -->
								</div>
								<div class="form-group d-md-flex">
									<div class="w-50 text-left">
										<label class="checkbox-wrap checkbox-primary mb-0">Remember Me
											<input type="checkbox" checked>
											<span class="checkmark"></span>
										</label>
									</div>
									<div class="w-50 text-md-right">
										<a href="#">Forgot Password</a>
									</div>
								</div>
							</form>
							<p class="text-center">Not a member? <a  href="<?php echo base_url().'login/register' ?>">Sign Up</a></p>
							<!---=========================================-->

							<div class="row">
								<div class="col-md-12"> <a class="btn btn-lg btn-google btn-block text-uppercase btn-outline" href="#"><img src="https://img.icons8.com/color/16/000000/google-logo.png"> login Using Google</a> </div>
							</div> <br>
							<!--=========================================================-->
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	<script src="<?php echo base_url() . 'js/jquery.min.js' ?>"></script>
	<script src="<?php echo base_url() . 'js/popper.js' ?>"></script>
	<script src="<?php echo base_url() . 'js/bootstrap.min.js' ?>"></script>
	<script src="<?php echo base_url() . 'js/main.js' ?>"></script>

</body>

</html>