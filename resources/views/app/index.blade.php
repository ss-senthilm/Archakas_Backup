@extends('app.layout')
@section('content')
  <!-- Hero Section -->
  <section id="hero" class="hero section">
    <div class="container">
      <div class="row gy-4">
        <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
          <h1 data-aos="fade-up">We offer modern solutions for your religious needs.</h1>
          <p data-aos="fade-up" data-aos-delay="100">We are team of certified religious consultants.</p>
          <div class="d-flex flex-column flex-md-row" data-aos="fade-up" data-aos-delay="200">
            @if (auth()->check())
              @if (auth()->user()->is_admin)
                <a href="{{route('search-archakas')}}" class="btn-exp-archaka">Explore Archakas <i
                    class="bi bi-arrow-right"></i></a>
              @else
                @if (session()->has('subscription'))
                  <a href="{{route('search-archakas')}}" class="btn-exp-archaka">Explore Archakas <i
                      class="bi bi-arrow-right"></i></a>
                @else
                  <a href="{{route('subscribe')}}" class="btn-get-started">Subscribe <i class="bi bi-arrow-right"></i></a>
                @endif
              @endif
            @else
              <a class="btn-getstarted flex-md-shrink-0" href="{{ route('login-page') }}">Login / Signup</a>
            @endif
            <a href="https://www.youtube.com/watch?v=Ateu6ATfy24"
              class="glightbox btn-watch-video d-flex align-items-center justify-content-center ms-0 ms-md-4 mt-4 mt-md-0"><i
                class="bi bi-play-circle"></i><span>Watch Video</span></a>
          </div>
        </div>
        <div class="col-lg-6 order-1 order-lg-2 hero-img" data-aos="zoom-out">
          <img src="{{ asset('app/img/temple-img.png') }}" class="img-fluid animated" alt="">
        </div>
      </div>
    </div>

  </section><!-- /Hero Section -->

  <!-- About Section -->
  <section id="about" class="about section">

    <div class="container" data-aos="fade-up">
      <div class="row gx-0">

        <div class="col-lg-6 d-flex flex-column justify-content-center" data-aos="fade-up" data-aos-delay="200">
          <div class="content">
            <h3>Who We Are</h3>
            <h2>We are team of certified religious consultants.</h2>
            <p>
              Archakas is a specialized platform dedicated to fulfilling all religious ceremony and pooja needs with
              convenience and authenticity. Our mobile application bridges the gap between customers and skilled Archakas
              (Purohithars), offering personalized, on-demand services right at the customer's doorstep. Whether it's a
              traditional housewarming ceremony, a sacred wedding ritual, or a simple pooja, Archakas ensures a seamless
              experience by providing qualified and experienced priests who adhere to traditional practices. With a focus
              on preserving cultural heritage while embracing modern technology, Archakas makes organizing religious
              ceremonies effortless and meaningful for everyone.
            </p>
            <div class="text-center text-lg-start">
              <a href="{{ route('about') }}"
                class="btn-read-more d-inline-flex align-items-center justify-content-center align-self-center">
                <span>Read More</span>
                <i class="bi bi-arrow-right"></i>
              </a>
            </div>
          </div>
        </div>

        <div class="col-lg-6 d-flex align-items-center" data-aos="zoom-out" data-aos-delay="200">
          <img src="{{ asset('app/img/about.png') }}" class="img-fluid h-75 rounded mx-auto d-block" alt="">
        </div>

      </div>
    </div>

  </section><!-- /About Section -->

  <!-- Values Section -->
  {{-- <section id="values" class="values section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
      <h2>Our Values</h2>
      <p>What we value most<br></p>
    </div><!-- End Section Title -->

    <div class="container">

      <div class="row gy-4">

        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
          <div class="card">
            <img src="{{ asset('app/img/values-1.png') }}" class="img-fluid" alt="">
            <h3>Ad cupiditate sed est odio</h3>
            <p>Eum ad dolor et. Autem aut fugiat debitis voluptatem consequuntur sit. Et veritatis id.</p>
          </div>
        </div><!-- End Card Item -->

        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
          <div class="card">
            <img src="{{ asset('app/img/values-2.png') }}" class="img-fluid" alt="">
            <h3>Voluptatem voluptatum alias</h3>
            <p>Repudiandae amet nihil natus in distinctio suscipit id. Doloremque ducimus ea sit non.</p>
          </div>
        </div><!-- End Card Item -->

        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="300">
          <div class="card">
            <img src="{{ asset('app/img/values-3.png') }}" class="img-fluid" alt="">
            <h3>Fugit cupiditate alias nobis.</h3>
            <p>Quam rem vitae est autem molestias explicabo debitis sint. Vero aliquid quidem commodi.</p>
          </div>
        </div><!-- End Card Item -->

      </div>

    </div>

  </section> --}}
  <!-- /Values Section -->

  <!-- Stats Section -->
  {{-- <section id="stats" class="stats section">

    <div class="container" data-aos="fade-up" data-aos-delay="100">

      <div class="row gy-4">

        <div class="col-lg-3 col-md-6">
          <div class="stats-item d-flex align-items-center w-100 h-100">
            <i class="bi bi-emoji-smile color-blue flex-shrink-0"></i>
            <div>
              <span data-purecounter-start="0" data-purecounter-end="232" data-purecounter-duration="1"
                class="purecounter"></span>
              <p>Happy Clients</p>
            </div>
          </div>
        </div><!-- End Stats Item -->

        <div class="col-lg-3 col-md-6">
          <div class="stats-item d-flex align-items-center w-100 h-100">
            <i class="bi bi-journal-richtext color-orange flex-shrink-0" style="color: #ee6c20;"></i>
            <div>
              <span data-purecounter-start="0" data-purecounter-end="521" data-purecounter-duration="1"
                class="purecounter"></span>
              <p>Projects</p>
            </div>
          </div>
        </div><!-- End Stats Item -->

        <div class="col-lg-3 col-md-6">
          <div class="stats-item d-flex align-items-center w-100 h-100">
            <i class="bi bi-headset color-green flex-shrink-0" style="color: #15be56;"></i>
            <div>
              <span data-purecounter-start="0" data-purecounter-end="1463" data-purecounter-duration="1"
                class="purecounter"></span>
              <p>Hours Of Support</p>
            </div>
          </div>
        </div><!-- End Stats Item -->

        <div class="col-lg-3 col-md-6">
          <div class="stats-item d-flex align-items-center w-100 h-100">
            <i class="bi bi-people color-pink flex-shrink-0" style="color: #bb0852;"></i>
            <div>
              <span data-purecounter-start="0" data-purecounter-end="15" data-purecounter-duration="1"
                class="purecounter"></span>
              <p>Hard Workers</p>
            </div>
          </div>
        </div><!-- End Stats Item -->

      </div>

    </div>

  </section> --}}
  <!-- /Stats Section -->

  <!-- Contact Section -->
  <section id="contact" class="contact section">

    <!-- Section Title -->
    <div class="container section-title" data-aos="fade-up">
      <!-- <h2>Contact</h2> -->
      <p>Contact Us</p>
    </div><!-- End Section Title -->

    <div class="container" data-aos="fade-up" data-aos-delay="100">

      <div class="row gy-4">

        <div class="col-lg-6">

          <div class="row gy-4">
            <div class="col-md-6 d-flex align-items-stretch">
              <div class="info-item w-100" data-aos="fade" data-aos-delay="200">
                <i class="bi bi-geo-alt"></i>
                <h3>Address</h3>
                <p class="mb-1">ANUGRAHA AGENCY</p>
                <p class="mb-0">19/8, Sannathi Mettu Street,<br>Salem, Tamil Nadu - 636 001</p>
              </div>
            </div>

            <div class="col-md-6 d-flex align-items-stretch">
              <div class="info-item w-100" data-aos="fade" data-aos-delay="300">
                <i class="bi bi-telephone"></i>
                <h3>Call Us</h3>
                <p class="mb-2">
                  D. Senthil Sivam Gurukkal<br>
                  +91 73051 52376
                </p>
                <p class="mb-0">
                  N. Balaji Sivam<br>
                  +91 97904 11240
                </p>
              </div>
            </div>

            <div class="col-md-6 d-flex align-items-stretch">
              <div class="info-item w-100" data-aos="fade" data-aos-delay="400">
                <i class="bi bi-envelope"></i>
                <h3>Email Us</h3>
                <p class="mb-0">dheepamvision1980@gmail.com</p>
              </div>
            </div>

            <div class="col-md-6 d-flex align-items-stretch">
              <div class="info-item w-100" data-aos="fade" data-aos-delay="500">
                <i class="bi bi-clock"></i>
                <h3>Open Hours</h3>
                <p class="mb-1">Monday - Friday</p>
                <p class="mb-0">9:00 AM - 05:00 PM</p>
              </div>
            </div>

          </div>

        </div>

        <div class="col-lg-6">

          <form action="{{ route('contact.send') }}" method="post" class="php-email-form" data-aos="fade-up"
            data-aos-delay="200">

            @csrf
            <div class="row gy-4">

              <div class="col-md-6">
                <input type="text" name="name" class="form-control" placeholder="Your Name" required="">
              </div>

              <div class="col-md-6 ">
                <input type="email" class="form-control" name="email" placeholder="Your Email" required="">
              </div>

              <div class="col-12">
                <input type="text" class="form-control" name="subject" placeholder="Subject" required="">
              </div>

              <div class="col-12">
                <textarea class="form-control" name="message" rows="6" placeholder="Message" required=""></textarea>
              </div>

              <div class="col-12 text-center">
                <div class="loading">Loading</div>
                <div class="error-message"></div>
                <div class="sent-message">Your message has been sent. Thank you!</div>
                <button type="submit">Send Message</button>
              </div>

            </div>
          </form>
        </div><!-- End Contact Form -->

      </div>

    </div>

  </section><!-- /Contact Section -->
@endsection

@section('newsletter')
  <div class="footer-newsletter">
    <div class="container">
      <div class="row justify-content-center text-center">
        <div class="col-lg-6">
          <h4>Join Our Newsletter</h4>
          <p>Subscribe to our newsletter and receive the latest updates.</p>
          <!-- <form action="{{ route('newsletter.store') }}" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200"> -->
          <form>
            @csrf
            <div class="newsletter-form">
              <input type="email" name="email" required>
              <input type="submit" value="Subscribe">
            </div>
            <!-- <div class="col-12 text-center">
            <div class="loading">Loading</div>
            <div class="error-message"></div>
            <div class="sent-message">
              Your subscription request has been sent. Thank you!
            </div> -->
        </div>
        </form>

      </div>
    </div>
  </div>
  </div>
@endsection