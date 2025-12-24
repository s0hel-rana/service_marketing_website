<!doctype html>
<html lang="en">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="icon" href="{{ asset('frontend') }}/assets/img/favicon.png" type="image/gif" sizes="16x16">

	<!-- Plugins -->
	<link href="{{ asset('assets/plugins/simplebar/css/simplebar.css') }}" rel="stylesheet" />
	<link href="{{ asset('assets/plugins/perfect-scrollbar/css/perfect-scrollbar.css') }}" rel="stylesheet" />
	<link href="{{ asset('assets/plugins/metismenu/css/metisMenu.min.css') }}" rel="stylesheet" />
	<link href="{{ asset('assets/css/pace.min.css') }}" rel="stylesheet" />
	<script src="{{ asset('assets/js/pace.min.js') }}"></script>

	<!-- Bootstrap & App CSS -->
	<link href="{{ asset('assets/css/bootstrap.min.css') }}" rel="stylesheet">
	<link href="{{ asset('assets/css/bootstrap-extended.css') }}" rel="stylesheet">
	<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500&display=swap" rel="stylesheet">
	<link href="{{ asset('assets/css/app.css') }}" rel="stylesheet">
	<link href="{{ asset('assets/css/icons.css') }}" rel="stylesheet">

	<title>Admin | Genz Marketing</title>

	<style>
		body {
			font-family: 'Roboto', sans-serif;
			background: linear-gradient(135deg, #667eea, #764ba2);
			min-height: 100vh;
		}

		.auth-container {
			display: flex;
			align-items: center;
			justify-content: center;
			min-height: 100vh;
			padding: 20px;
		}

		.auth-card {
			display: flex;
			background: #fff;
			border-radius: 20px;
			overflow: hidden;
			box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
			max-width: 1000px;
			width: 100%;
		}

		.auth-left {
			flex: 1;
			padding: 50px 40px;
			display: flex;
			flex-direction: column;
			justify-content: center;
		}

		.auth-left h2 {
			font-weight: 600;
			color: #333;
			margin-bottom: 30px;
		}

		.auth-right {
			flex: 1;
			background: url('{{ asset('assets/images/admin-login-bg.jpg') }}') center/cover no-repeat;
			position: relative;
            z-index:11;
            align-content: center;
            text-align: center;
		}

		.auth-right::before {
			content: "";
			position: absolute;
			inset: 0;
		}
        .auth-right img{
            position: relative;
            z-index: 1111;
        }

		.form-label {
			font-weight: 500;
		}

		.form-control {
			padding: 12px 15px;
			border-radius: 10px;
			border: 1px solid #ddd;
		}

		.btn-primary {
			background: #667eea;
			border: none;
			border-radius: 10px;
			padding: 12px;
			font-weight: 500;
			transition: 0.3s;
		}

		.btn-primary:hover {
			background: #5a67d8;
		}

		.text-end a {
			color: #667eea;
			text-decoration: none;
			font-size: 14px;
		}

		.text-end a:hover {
			text-decoration: underline;
		}

		@media (max-width: 991px) {
			.auth-card {
				flex-direction: column;
			}
			.auth-right {
				height: 250px;
			}
		}
	</style>
</head>

<body>
	<div class="auth-container">
		<div class="auth-card">
            <!-- Right Side (Image) -->
			<div class="auth-right">
				<img src="{{ asset('assets/images/icons/tri.png') }}" alt="">
			</div>
			<!-- Left Side (Form) -->
			<div class="auth-left">
				<div class="mb-4 text-center">
					<img width="320" height="100" src="{{ getSettingValue('web_logo') ? asset('uploads').'/'.getSettingValue('web_logo') : 'No Image' }}" alt="">
				</div>

				@yield('content')
			</div>
		</div>
	</div>

	<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
	<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
	<script>
		$(document).ready(function () {
			$("#show_hide_password a").on('click', function (event) {
				event.preventDefault();
				let passwordInput = $('#show_hide_password input');
				let icon = $('#show_hide_password i');
				if (passwordInput.attr("type") === "password") {
					passwordInput.attr('type', 'text');
					icon.removeClass("bx-hide").addClass("bx-show");
				} else {
					passwordInput.attr('type', 'password');
					icon.removeClass("bx-show").addClass("bx-hide");
				}
			});

			$("#show_hide_con_password a").on('click', function (event) {
				event.preventDefault();
				let passwordInput = $('#show_hide_con_password input');
				let icon = $('#show_hide_con_password i');
				if (passwordInput.attr("type") === "password") {
					passwordInput.attr('type', 'text');
					icon.removeClass("bx-hide").addClass("bx-show");
				} else {
					passwordInput.attr('type', 'password');
					icon.removeClass("bx-show").addClass("bx-hide");
				}
			});
		});
	</script>
</body>
</html>
