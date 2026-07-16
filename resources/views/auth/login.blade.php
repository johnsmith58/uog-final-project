<!DOCTYPE html>
<html lang="en">
	<!--begin::Head-->
	<head><base href="../../../">
		<title>{{ env('APP_NAME') }} | Login</title>
		<meta charset="utf-8" />
        <link rel="shortcut icon" href="{{ asset('backend/media/logos/favicon.ico') }}" />
		<!--begin::Fonts-->
		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta property="og:locale" content="en_US" />
		<meta property="og:type" content="article" />
		<meta property="og:title" content="{{ env('APP_NAME') }}" />
		<link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,500,600,700" />
		<!--end::Fonts-->
		<!--begin::Global Stylesheets Bundle(used by all pages)-->
		<link href="{{ asset('backend/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
		<link href="{{ asset('backend/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
		<!--end::Global Stylesheets Bundle-->
	</head>
	<!--end::Head-->
	<!--begin::Body-->
	<body id="kt_body" class="bg-body">
		<!--begin::Main-->
		<!--begin::Root-->
		<div class="d-flex flex-column flex-root">
			<!--begin::Authentication - Sign-in -->
			<div class="d-flex flex-column flex-lg-row flex-column-fluid">
				<!--begin::Aside-->
				<div class="d-flex flex-column flex-lg-row-auto w-xl-600px positon-xl-relative" style="background-color: #FFFFFF">
					<!--begin::Wrapper-->
					<div class="d-flex flex-column position-xl-fixed top-0 bottom-0 w-xl-600px scroll-y">
						<!--begin::Content-->
						<div class="d-flex flex-row-fluid flex-column text-center p-10 pt-lg-20" style="margin-top: 70px;">
							<!--begin::Logo-->
							<div class="mb-5">
								<img alt="Logo" src="{{ asset(env('APP_LOGO')) }}" class="h-60px" />
                            </div>
							<!--end::Logo-->
							<!--begin::Description-->
							{{-- <p class="fw-bold fs-2" style="color: #7E8299;">Admin Login Page</p> --}}
							<!--end::Description-->
						</div>
						<!--end::Content-->
						<!--begin::Illustration-->
						<div class="d-flex flex-row-auto bgi-no-repeat bgi-position-x-center bgi-size-contain bgi-position-y-bottom min-h-100px min-h-lg-350px" style="margin-bottom: 20px;background-image: url({{ asset('backend/media/illustrations/sketchy-1/13.png') }}"></div>
						<!--end::Illustration-->
					</div>
					<!--end::Wrapper-->
				</div>
				<!--end::Aside-->
				<!--begin::Body-->
				<div class="d-flex flex-column flex-lg-row-fluid py-10" style="background-color: #F3F5F9;">
					<!--begin::Content-->
					<div class="d-flex flex-center flex-column flex-column-fluid">
						<!--begin::Wrapper-->
						<div class="w-lg-500px p-10 p-lg-15 mx-auto">
							<!--begin::Form-->
							<form class="form w-100" action="{{ route('login') }}" method="POST">
                                @csrf
								<!--begin::Heading-->
								<div class="mb-10">
									<!--begin::Title-->
									<h1 class="text-dark mb-3">{{ __('default.sign_in') }}</h1>
									<!--end::Title-->
								</div>
								<!--begin::Heading-->
								<!--begin::Input group-->
								<div class="fv-row mb-10">
									<!--begin::Label-->
									<label class="form-label fs-6 fw-bolder text-dark">{{ __('default.username') }}</label>
									<!--end::Label-->
									<!--begin::Input-->
                                    <input id="username" type="text" style="background-color: #fff;" class="form-control form-control-lg form-control-solid @error('username') is-invalid @enderror" name="username" value="{{ old('username') }}"  autocomplete="username" autofocus>

                                    @error('username')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
									<!--end::Input-->
								</div>
								<!--end::Input group-->
								<!--begin::Input group-->
								<div class="fv-row mb-10">
									<!--begin::Wrapper-->
									<div class="d-flex flex-stack mb-2">
										<!--begin::Label-->
										<label class="form-label fw-bolder text-dark fs-6 mb-0">{{ __('default.password') }}</label>
										<!--end::Label-->
										<!--begin::Link-->
                                        @if (Route::has('password.request'))
                                            <a class="link-primary fs-6 fw-bolder" href="{{ route('password.request') }}">
												{{ __('default.forget_password') }}
                                            </a>
                                        @endif
										<!--end::Link-->
									</div>
									<!--end::Wrapper-->
									<!--begin::Input-->
                                    <input id="password" type="password" style="background-color: #fff;" class="form-control form-control-lg form-control-solid @error('password') is-invalid @enderror" name="password"  autocomplete="current-password">

                                    @error('password')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
									<!--end::Input-->
								</div>
								<div class="row mb-10">
									<div class="col-md-6">
										<div class="form-check">
											<input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>

											<label class="form-check-label" for="remember">
												{{ __('default.remember_me') }}
											</label>
										</div>
									</div>
								</div>
								<!--end::Input group-->
								<!--begin::Actions-->
								<div class="">
									<!--begin::Submit button-->
                                    <button id="saveButton" type="submit" class="btn btn-primary btn-lg" onclick="handleSaveClick(this)"
                                        data-submit="save" data-icon='<i class="bi bi-pencil-square"></i> Save'> {{ __('default.login') }}
                                    </button>
									<!--end::Submit button-->
								</div>
								<!--end::Actions-->
							</form>
							<!--end::Form-->
						</div>
						<!--end::Wrapper-->
					</div>
					<!--end::Content-->
				</div>
				<!--end::Body-->
			</div>
			<!--end::Authentication - Sign-in-->
		</div>
		<!--end::Root-->
		<!--end::Main-->
		<!--begin::Javascript-->
		<script>var hostUrl = "assets/";</script>
		<!--begin::Global Javascript Bundle(used by all pages)-->
		<script src="{{ asset('backend/plugins/global/plugins.bundle.js') }}"></script>
		<script src="{{ asset('backend/js/scripts.bundle.js') }}"></script>
		<!--end::Global Javascript Bundle-->
		<!--begin::Page Custom Javascript(used by this page)-->
		<script src="{{ asset('backend/js/custom/authentication/sign-in/general.js') }}"></script>
		<!--end::Page Custom Javascript-->
		<!--end::Javascript-->
	</body>
	<!--end::Body-->


    <script>
        function handleSaveClick(button) {

            //add loading
            button.classList.add('btn-loading');
            button.innerHTML =
                '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Loading...';

            const submitType = button.dataset.submit;
            const icon = button.dataset.icon;
            document.getElementById('submit_type').value = submitType;

            setTimeout(function() {
                button.classList.remove('btn-loading');
                button.innerHTML = icon;
            }, 2000);
        }
    </script>
</html>
