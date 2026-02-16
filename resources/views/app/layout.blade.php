@php
  $username = auth()->check() ? auth()->user()->name : 'Username not Available';
  $maxLength = 12;
  $isLong = mb_strlen($username) > $maxLength;
@endphp


<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>{{config('app.name')}}</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="{{ asset('app/img/favicon.png') }}" rel="icon">
  <link href="{{ asset('app/img/apple-touch-icon.png') }}" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Nunito:ital,wght@0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">

  <link href="{{asset('lib/DataTables/datatables.min.css')}}" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="{{ asset('app/vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
  <link href="{{ asset('app/vendor/bootstrap-icons/bootstrap-icons.css') }}" rel="stylesheet">
  <link href="{{ asset('app/vendor/aos/aos.css') }}" rel="stylesheet">
  <link href="{{ asset('app/vendor/glightbox/css/glightbox.min.css') }}" rel="stylesheet">
  <link href="{{ asset('app/vendor/swiper/swiper-bundle.min.css') }}" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="{{ asset('app/css/main.css') }}" rel="stylesheet">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

  <style>
    .btn-registration {
      font-family: var(--nav-font);
      color: var(--contrast-color);
      font-weight: 500;
    }

    #cookieConsentBanner {
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
      background-color: #333;
      color: white;
      padding: 15px;
      text-align: center;
      z-index: 9999;
      display: none;
    }

    #cookieConsentBanner button {
      background-color: #f4a261;
      color: white;
      border: none;
      padding: 10px 20px;
      cursor: pointer;
    }

    #cookieConsentBanner button:hover {
      background-color: #e76f51;
    }

    .alert>ul {
      margin-bottom: 0rem !important;
    }

    /* Styling for input fields */
    input,
    select,
    textarea {
      font-size: 0.9em !important;
      /* Set font size */
      color: #333 !important;
      /* Set text color */
      font-family: Arial, sans-serif !important;
      /* Optional: set the font family */
    }

    /* Additional styling for textareas (optional) */
    textarea {
      padding: 10px;
      /* Add padding inside textarea */
      border: 1px solid #ccc;
      /* Border styling */
      border-radius: 4px;
      /* Optional: rounded corners */
    }

    /* Additional styling for select fields (optional) */
    select {
      padding: 8px;
      /* Padding inside select box */
      border: 1px solid #ccc;
      /* Border styling */
      border-radius: 4px;
      /* Optional: rounded corners */
    }

    /* copyright {
      padding-bottom: 0 !important;
    } */

    /* Reduce space after About section */
    #about.section {
      padding-bottom: 40px;
    }

    /* Reduce space before Contact section */
    #contact.section {
      padding-top: 40px;
    }

    footer {
      padding-bottom: 0 !important;
    }

    /* Default: absolute positioned (overlays content) */
    #header {
      position: absolute;
      top: 0;
      left: 0;
      right: 0;
      width: 100%;
      z-index: 997;
      background-color: transparent;
      /* Transparent initially */
      transition: all 0.5s;
    }

    /* When scrolled: becomes fixed with white background */
    #header.header-scrolled {
      position: fixed;
      top: 0;
      background-color: rgba(255, 255, 255, 0.95);
      box-shadow: 0px 0px 20px 0px rgba(0, 0, 0, 0.1);
    }
  </style>
  @yield('css')
</head>

<body class="index-page">
  <!-- Cookie Consent Banner -->
  <div id="cookieConsentBanner">
    <p>
      We use cookies to ensure you get the best experience on our website.
      <a href="/privacy-policy" style="color: #f4a261;">Learn more</a>
    </p>
    <button id="acceptCookiesBtn">Accept Cookies</button>
  </div>
  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a href="/" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <img src="{{ asset('app/img/logo.png') }}" alt="">
        <h1 class="sitename">{{ config('app.name') }}</h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="/" class="active">Home<br></a></li>
          <li><a href="{{ route('about') }}">About Us</a></li>
          <!-- <li><a href="{{ route('onboarding') }}">Services</a></li> -->
          {{-- <li><a href="#services">Services</a></li>
          <li><a href="#portfolio">Portfolio</a></li>
          <li><a href="#team">Team</a></li>
          <li><a href="blog.html">Blog</a></li>
          <li class="dropdown"><a href="#"><span>Dropdown</span> <i class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li><a href="#">Dropdown 1</a></li>
              <li class="dropdown"><a href="#"><span>Deep Dropdown</span> <i
                    class="bi bi-chevron-down toggle-dropdown"></i></a>
                <ul>
                  <li><a href="#">Deep Dropdown 1</a></li>
                  <li><a href="#">Deep Dropdown 2</a></li>
                  <li><a href="#">Deep Dropdown 3</a></li>
                  <li><a href="#">Deep Dropdown 4</a></li>
                  <li><a href="#">Deep Dropdown 5</a></li>
                </ul>
              </li>
              <li><a href="#">Dropdown 2</a></li>
              <li><a href="#">Dropdown 3</a></li>
              <li><a href="#">Dropdown 4</a></li>
            </ul>
          </li>
          <li class="listing-dropdown"><a href="#"><span>Listing Dropdown</span> <i
                class="bi bi-chevron-down toggle-dropdown"></i></a>
            <ul>
              <li>
                <a href="#">Column 1 link 1</a>
                <a href="#">Column 1 link 2</a>
                <a href="#">Column 1 link 3</a>
              </li>
              <li>
                <a href="#">Column 2 link 1</a>
                <a href="#">Column 2 link 2</a>
                <a href="#">Column 3 link 3</a>
              </li>
              <li>
                <a href="#">Column 3 link 1</a>
                <a href="#">Column 3 link 2</a>
                <a href="#">Column 3 link 3</a>
              </li>
              <li>
                <a href="#">Column 4 link 1</a>
                <a href="#">Column 4 link 2</a>
                <a href="#">Column 4 link 3</a>
              </li>
              <li>
                <a href="#">Column 5 link 1</a>
                <a href="#">Column 5 link 2</a>
                <a href="#">Column 5 link 3</a>
              </li>
            </ul>
          </li> --}}
          <li><a href="/#contact">Contact</a></li>
          {{-- <li><a href="#location">Location</a></li>
          <li><a href="#sitemap">Site Map</a></li> --}}
          <!-- <li><a href="/#grievences">Grievences</a></li> -->
          @if (auth()->check() && auth()->user()->is_admin == 1)
            <li class="dropdown"><a href="#"><span>Onboard Management</span> <i
                  class="bi bi-chevron-down toggle-dropdown"></i></a>
              <ul>
                <li><a href="{{route('admin_onboarding')}}">Pending Onboarding</a></li>
                <li><a href="{{route('admin_approved_providers')}}">Approved Archakas</a></li>
                <li><a href="{{route('admin_bulk_onboarding')}}">Bulk Onboarding</a></li>
                <li><a href="{{route('admin_serviceproviders_onboard')}}">Onboarding</a></li>
              </ul>
            </li>
          @endif
          @if (auth()->check())
            {{-- @isset($onboardingRequest) --}}
            @if(empty($onboardingRequest))
              @if (auth()->user()->is_admin !== 1)
                <li class="p-1"><a class="btn-getstarted flex-md-shrink-0" href="{{ route('onboarding') }}"><i
                      class="bi-door-open"></i>&nbsp;Onboarding</a></li>
              @endif
            @else
              @if (isset($onboardingRequest->is_approved) && $onboardingRequest->is_approved == 1)
                <li class="p-1"><a href="#"
                    class="flex-md-shrink-0 btn btn-success text-white btn-sm small p-1">{{$onboardingRequest->provider_type}}</a>
                </li>
              @else
                <li class="p-1"><a href="#" class="flex-md-shrink-0 btn btn-outline-info btn-sm small p-1 onboard_class"><i
                      class="bi-exclamation-circle"></i>&nbsp;Onboard Pending</a></li>
              @endif
            @endif
            {{-- @endisset --}}
          @endif
          @if (auth()->check())
            @if (session()->has('subscription'))
              <li class="p-1"><a href="#"
                  class="flex-md-shrink-0 btn btn-outline-success btn-sm small p-1 subscription_class"><i
                    class="bi-hand-thumbs-up-fill"></i>&nbsp;Active Subscription</a></li>
            @else
              {{-- <li class="p-1"><a href="#"
                  class="flex-md-shrink-0 btn btn-outline-success btn-sm small p-1 subscription_class"><i
                    class="bi-hand-thumbs-up-fill"></i>&nbsp;Active Subscription</a></li> --}}
              @if (auth()->user()->is_admin)
                <li class="p-1"><a href="#"
                    class="flex-md-shrink-0 btn btn-outline-success btn-sm small p-1 subscription_class"><i
                      class="bi-hand-thumbs-up-fill"></i>&nbsp;You are Admin</a></li>
              @else
                <li class="p-1">
                  <!-- <a href="{{route('subscribe')}}" class="btn-get-started">Subscribe <i
                            class="bi bi-arrow-right"></i></a></li> -->
                  <a href="#" class="btn-get-started">Subscribe <i class="bi bi-arrow-right"></i></a>
                </li>
              @endif
            @endif
            <li class="dropdown"><a href="#"><span>My Account</span> <i
                  class="bi bi-chevron-down toggle-dropdown"></i></a>
              <ul>
                <li class="p-1"><a href="{{ route('home')}}" @if($isLong) data-bs-toggle="tooltip" data-bs-placement="top"
                title="{{ auth()->user()->name }}" @endif><i class="bi bi-person"></i>
                    {{ $isLong ? mb_substr(auth()->user()->name, 0, $maxLength) . '…' : auth()->user()->name }}</a></li>
                <!-- <li class="p-1"><a href="#"><i class="bi bi-person-circle"></i>&nbsp;Profile</a></li> -->
                <li class="p-1"><a href="{{ route('logout') }}"><i class="bi bi-box-arrow-right"></i>&nbsp;Logout</a></li>
              </ul>
            </li>
          @else
            <a class="btn-getstarted flex-md-shrink-0" href="{{ route('login-page') }}">Login / Signup</a>
          @endif
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>
    </div>
  </header>

  <main class="main">
    @yield('content')
  </main>

  <footer id="footer" class="footer">

    @yield('newsletter')

    <div class="container footer-top">
      <div class="row gy-4">
        <div class="col-lg-4 col-md-6 footer-about">
          <a href="{{route('home')}}" class="d-flex align-items-center">
            <img src="{{ asset('app/img/favicon.png') }}" alt="">&nbsp;&nbsp;<span
              class="sitename">{{ config('app.name', 'Triwings') }}</span>
          </a>
          <div class="footer-contact pt-3">
            <p>ANUGRAHA AGENCY</p>
            <p>19/8, Sannathi Mettu Street,</p>
            <p>Salem, Tamil Nadu - 636 001</p>
            <p class="mt-3"><strong>Phone:</strong> <span>
                <p>D. Senthil Sivam Gurukkal +91 73051 52376</p>
                <p>N. Balaji Sivam +91 97904 11240</p>
              </span></p>
            <p><strong>Email:</strong> <span>
                <p>dheepamvision1980@gmail.com</p>
              </span></p>
          </div>
        </div>

        <div class="col-lg-2 col-md-3 footer-links">
          <h4>Useful Links</h4>
          <ul>
            <li><i class="bi bi-chevron-right"></i> <a href="{{ route('home') }}">Home</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="{{ route('about') }}">About us</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="/#contact">Contact Us</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="{{route('onboarding')}}">Our Services</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="#">Terms of service</a></li>
          </ul>
        </div>

        <!-- <div class="col-lg-2 col-md-3 footer-links">
          <h4>Our Services</h4>
          <ul>
            <li><i class="bi bi-chevron-right"></i> <a href="{{ route('onboarding') }}">Sivachariyar</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="{{ route('onboarding') }}">Iyengar</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="{{ route('onboarding') }}">Saurashtra Brahmin</a></li>
            <li><i class="bi bi-chevron-right"></i> <a href="{{ route('onboarding') }}">Other Brahmin</a></li>
          </ul>
        </div> -->

        <div class="col-lg-4 col-md-12">
          <h4>Follow Us</h4>
          <p>Connect with us on social media</p>
          <div class="social-links d-flex">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
            <a href="https://www.youtube.com/@DHEEPAMCHANNEL"><i class="bi bi-youtube"></i></a>
          </div>
        </div>

      </div>
    </div>

    <div class="container copyright text-center mt-4 mb-6">
      <p>© <span>Copyright</span> <strong class="px-1 sitename">{{ config('app.name', 'Triwings') }}</strong> <span>All
          Rights Reserved</span></p>
      <div class="credits">
        Designed by <a href="https://triwings.in/">Triwings Infotech</a>
      </div>
    </div>

  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i
      class="bi bi-arrow-up-short"></i></a>

  <!-- Vendor JS Files -->
  <script src="{{ asset('js/jquery-3.7.1.min.js')}}"></script>
  <script src="{{ asset('js/jquery-ui.min.js')}}"></script>
  <script src="{{asset('lib/DataTables/datatables.min.js')}}"></script>
  <script src="{{ asset('app/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('app/vendor/php-email-form/validate.js') }}"></script>
  <script src="{{ asset('app/vendor/aos/aos.js') }}"></script>
  <script src="{{ asset('app/vendor/glightbox/js/glightbox.min.js') }}"></script>
  <script src="{{ asset('app/vendor/purecounter/purecounter_vanilla.js') }}"></script>
  <script src="{{ asset('app/vendor/imagesloaded/imagesloaded.pkgd.min.js') }}"></script>
  <script src="{{ asset('app/vendor/isotope-layout/isotope.pkgd.min.js') }}"></script>
  <script src="{{ asset('app/vendor/swiper/swiper-bundle.min.js') }}"></script>

  <!-- Main JS File -->
  <script src="{{ asset('app/js/main.js') }}"></script>

  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


  <script>
    // Check if the user has already accepted cookies
    if (!localStorage.getItem('cookiesAccepted')) {
      document.getElementById('cookieConsentBanner').style.display = 'block';
    }

    // Event listener for accepting cookies
    document.getElementById('acceptCookiesBtn').addEventListener('click', function () {
      // Store the user's consent in localStorage
      localStorage.setItem('cookiesAccepted', 'true');

      // Hide the banner
      document.getElementById('cookieConsentBanner').style.display = 'none';
    });

    document.addEventListener("DOMContentLoaded", function () {
      var tooltipTriggerList = [].slice.call(
        document.querySelectorAll('[data-bs-toggle="tooltip"]')
      );

      tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
      });
    });

    const selectHeader = document.querySelector('#header');

    if (selectHeader) {
      const headerScrolled = () => {
        if (window.scrollY > 100) {
          selectHeader.classList.add('header-scrolled');
        } else {
          selectHeader.classList.remove('header-scrolled');
        }
      }

      window.addEventListener('load', headerScrolled);
      window.addEventListener('scroll', headerScrolled);
    }
  </script>


  {{--
  <script>
    // Check if the cookie is not set
    if (!document.cookie.includes('cookies_accepted=true')) {
      document.getElementById('cookieConsentBanner').style.display = 'block';
    }

    // Event listener for accepting cookies
    document.getElementById('acceptCookiesBtn').addEventListener('click', function () {
      // Send an AJAX request to accept the cookies
      fetch('/accept-cookies', { method: 'POST' })
        .then(response => {
          // After accepting, hide the banner
          document.getElementById('cookieConsentBanner').style.display = 'none';
        });
    });
  </script> --}}


  @yield('js')
</body>

</html>