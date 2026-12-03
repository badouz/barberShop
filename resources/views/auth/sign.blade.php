<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Purple Admin</title>
    <!-- plugins:css -->
    <link rel="stylesheet" href="/assets/vendors/mdi/css/materialdesignicons.min.css">
    <link rel="stylesheet" href="/assets/vendors/ti-icons/css/themify-icons.css">
    <link rel="stylesheet" href="/assets/vendors/css/vendor.bundle.base.css">
    <link rel="stylesheet" href="/assets/vendors/font-awesome/css/font-awesome.min.css">
    <!-- endinject -->
    <!-- Plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <!-- endinject -->
    <!-- Layout styles -->
    <link rel="stylesheet" href="/assets/css/style.css">
    <!-- End layout styles -->
    <link rel="icon" type="image/png" href="{{ asset('assets/images/logoC.png') }}">
    <style>
      .auth-form-light { border-top: 4px solid #1769e0; border-radius: 18px; box-shadow: 0 18px 48px rgba(15, 45, 90, .12); }
      .auth-form-light .brand-logo img { width: 132px; height: 106px; object-fit: contain; }
      .btn-gradient-primary, .auth-form-btn { background: linear-gradient(120deg, #2b83f6, #1454b8) !important; border-color: #1769e0 !important; }
      .auth-link, .text-primary { color: #1769e0 !important; }
      @media (max-width: 575.98px) { .auth-form-light { padding: 1.5rem !important; } }
    </style>
      @include('partials.analytics')
  </head>
  <body>
    <div class="container-scroller">
      <div class="container-fluid page-body-wrapper full-page-wrapper">
        <div class="content-wrapper d-flex align-items-center auth">
          <div class="row flex-grow">
            <div class="col-lg-4 mx-auto">
              <div class="auth-form-light text-left p-5">
                <div class="brand-logo">
                  <a href="{{ route('index') }}" aria-label="Go to the homepage"><img src="{{ asset('assets/images/logoC.png') }}" alt="7assen Barber Shop"></a>
                </div>
                <h4>New here?</h4>
                <h6 class="font-weight-light">Signing up is easy. It only takes a few steps</h6>
                <form class="pt-3" method='POST' action="">
                    @csrf
                  <div class="form-group">
                    <input name="name" type="text" class="form-control form-control-lg" placeholder="Name">
                  </div>
                  <div class="form-group">
                    <input name="phone" type="number" class="form-control form-control-lg" placeholder="phone">
                  </div>
                  <div class="form-group">
                    <input name="city" type="text" class="form-control form-control-lg" placeholder="city">
                  </div>
                  <div class="form-group">
                    <input name="address" type="text" class="form-control form-control-lg" placeholder="address">
                  </div>
                  <div class="form-group">
                    <input name="zip" type="text" class="form-control form-control-lg" placeholder="zip">
                  </div>
                  <div class="form-group">
                    <input name="email" type="email" class="form-control form-control-lg" id="exampleInputEmail1" placeholder="Email">
                  </div>
                  <div class="form-group">
                    <input name="password" type="password" class="form-control form-control-lg" id="exampleInputPassword1" placeholder="Password">
                  </div>
                  <div class="mb-4">
                    <div class="form-check">
                      <label class="form-check-label text-muted">
                        <input type="checkbox" class="form-check-input"> I agree to all Terms & Conditions </label>
                    </div>
                  </div>
                  <div class="mt-3 d-grid gap-2">
                    <button type="submit" class="btn btn-block btn-gradient-primary btn-lg font-weight-medium auth-form-btn" href="{{ route('login') }}">SIGN IN</button>
                  </div>
                  <div class="text-center mt-4 font-weight-light"> Already have an account? <a href="{{ route('login') }}" class="text-primary">Login</a>
                  </div>
                </form>
              </div>
            </div>
          </div>
        </div>
        <!-- content-wrapper ends -->
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- plugins:js -->
    <script src="/assets/vendors/js/vendor.bundle.base.js"></script>
    <!-- endinject -->
    <!-- Plugin js for this page -->
    <!-- End plugin js for this page -->
    <!-- inject:js -->
    <script src="/assets/js/off-canvas.js"></script>
    <script src="/assets/js/misc.js"></script>
    <script src="/assets/js/settings.js"></script>
    <script src="/assets/js/todolist.js"></script>
    <script src="/assets/js/jquery.cookie.js"></script>
    <!-- endinject -->
  </body>
</html>
