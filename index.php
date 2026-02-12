
	<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>
<!DOCTYPE html>
	<html lang="zxx">

	<head>
		<!-- Meta -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<?php
		include 'includes/header_links.php';
		?>
		<title>PHP | Laravel Developer - Tauseef Aslam</title>
	<style>
html, body {
  overflow: auto;
  height: auto;
}
	</style>
	</head>

	<body data-bs-spy="scroll" class="home-developer" data-bs-target="#site-navbar">

		<!-- PRE LOADER -->
		<!-- <div class="preloader js-preloader flex-center">
			<div class="dots">
				<div class="dot"></div>
				<div class="dot"></div>
				<div class="dot"></div>
			</div>
		</div> -->

		<?php
		include 'includes/header.php';
		?>

		<?php
		include 'front_section.php';
		?>
		<?php
		include 'introduction.php';
		?>

		<?php
		include 'about.php';
		?>

		<?php
		include 'experience.php';
		?>

		<?php
		include 'skills.php';
		?>
		<?php
		include 'portfolio.php';
		?>

		<?php
		// include 'services.php';
		?>

		<?php
		include 'feature.php';
		?>

		<?php
		// include 'testonominal.php';
		?>

		<?php
		// include 'blog.php';
		?>
		<?php
		// include 'partner.php';
		?>
		<?php
		include 'contact.php';
		?>
		<?php
		include 'includes/footer.php';
		?>

		<?php
		include 'includes/footer_links.php';
		?>
	</body>

	</html>
