@extends('zen/layout/main')
@section('content')
    

<section id="hero-slider" class="hero-slider">
  <div class="container-md" data-aos="fade-in">
      <div class="row">
          <div class="col-12">
              <div class="swiper sliderFeaturedPosts">
                  <div class="swiper-wrapper">
                      @foreach ($heroSliderData as $item)
                      <div class="swiper-slide">
                          <!-- Mengarahkan ke halaman detail berita berdasarkan ID -->
                          <a href="{{ route('home.detailBerita', $item->id_berita) }}"" class="img-bg d-flex align-items-end" style="background-image: url('{{ asset('storage/img/' . $item->gambar_berita) }}');">
                              <div class="img-bg-inner">
                                  <h2>{{ $item->judul_berita }}</h2>
                                  <p>{!! substr($item->isi_berita, 0, 200) !!}</p>
                              </div>
                          </a>
                      </div>
                      @endforeach
                  </div>
                  <div class="custom-swiper-button-next">
                      <span class="bi-chevron-right"></span>
                  </div>
                  <div class="custom-swiper-button-prev">
                      <span class="bi-chevron-left"></span>
                  </div>
                  <div class="swiper-pagination"></div>
              </div>
          </div>
      </div>
  </div>
</section>

<section class="py-5 bg-light">
  <div class="container px-5">
      <div class="row gx-5">
          <div class="col-xl-8">
              <h2 class="fw-bolder fs-5 mb-4 ">Trending</h2>
              
              @foreach ($mostViews as $mv)
              <div class="mb-5">
                  <div class="small text-muted">{{$mv->kategori->nama_kategori}}</div>
                  <a class="link-dark" href="{{ route('home.detailBerita', $mv->id_berita) }}"><h3>{{$mv->judul_berita}}</h3></a>
              </div>
              @endforeach

              
              <div class="text-end mb-5 mb-xl-0">
                  <a class="text-decoration-none" href="{{ route('home.berita') }}">
                      Semua Berita
                      <i class="bi bi-arrow-right"></i>
                  </a>
              </div>
          </div>


          <div class="col-xl-4">
              <div class="card border-0 h-100">
                  <div class="card-body p-4">
                      <div class="d-flex h-100 align-items-center justify-content-center">
                          <div class="text-center">
                              <div class="h6 fw-bolder">Contact</div>
                              <p class="text-muted mb-4">
                                  For press inquiries, email us at
                                  <br />
                                  <a href="#!">press@domain.com</a>
                              </p>
                              <div class="h6 fw-bolder">Follow us</div>
                              <a class="fs-5 px-2 link-dark" href="#!"><i class="bi-twitter"></i></a>
                              <a class="fs-5 px-2 link-dark" href="#!"><i class="bi-facebook"></i></a>
                              <a class="fs-5 px-2 link-dark" href="#!"><i class="bi-linkedin"></i></a>
                              <a class="fs-5 px-2 link-dark" href="#!"><i class="bi-youtube"></i></a>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </div>
  </div>
</section>

<section class="py-5">
  <div class="container px-5">
      <h2 class="fw-bolder fs-5 mb-4">Berita Terbaru</h2>
   <div class="row gx-5">
          @foreach ($berita as $row)
          <div class="col-lg-4 mb-5">
              <div class="card h-100 shadow border-0">
                  <img class="card-img-top" src="{{ asset('storage/img/' . $row->gambar_berita) }}" alt="{{$row->judul_berita}}"/>
                  <div class="card-body p-4">
                      <div class="badge bg-primary bg-gradient rounded-pill mb-2">{{$row->kategori->nama_kategori}}</div>
                      <a class="text-decoration-none link-dark stretched-link" href="{{ route('home.detailBerita', $row->id_berita) }}"><div class="h5 card-title mb-3">
                          {{$row->judul_berita}}</div>
                      </a>
                      <p class="card-text mb-0">{!! substr($row->isi_berita, 0, 200) !!}...</p>
                  </div>
                  <div class="card-footer p-4 pt-0 bg-transparent border-top-0">
                      <div class="d-flex align-items-end justify-content-between">
                          <div class="d-flex align-items-center">
                              <div class="small">
                                  <div class="fw-bold">Admin</div>
                                  <div class="text-muted">{{$row->created_at}}</div>
                              </div>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
          @endforeach
      </div>
      <div class="text-end mb-5 mb-xl-0">
        <a class="text-decoration-none" href="{{ route('home.berita') }}">
            Semua Berita
            <i class="bi bi-arrow-right"></i>
        </a>
    </div>
  </div>

  
</section>
  <!-- ======= Business Category Section ======= -->
  <section class="category-section">
    <div class="container" data-aos="fade-up">

      <div class="section-header d-flex justify-content-between align-items-center mb-5">
        <h2>Business</h2>
        <div><a href="category.html" class="more">See All Business</a></div>
      </div>

      <div class="row">
        <div class="col-md-9 order-md-2">

          <div class="d-lg-flex post-entry-2">
            <a href="single-post.html" class="me-4 thumbnail d-inline-block mb-4 mb-lg-0">
              <img src="assets/img/post-landscape-3.jpg" alt="" class="img-fluid">
            </a>
            <div>
              <div class="post-meta"><span class="date">Business</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
              <h3><a href="single-post.html">What is the son of Football Coach John Gruden, Deuce Gruden doing Now?</a></h3>
              <p>Lorem ipsum dolor sit amet consectetur adipisicing elit. Distinctio placeat exercitationem magni voluptates dolore. Tenetur fugiat voluptates quas, nobis error deserunt aliquam temporibus sapiente, laudantium dolorum itaque libero eos deleniti?</p>
              <div class="d-flex align-items-center author">
                <div class="photo"><img src="assets/img/person-4.jpg" alt="" class="img-fluid"></div>
                <div class="name">
                  <h3 class="m-0 p-0">Wade Warren</h3>
                </div>
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-lg-4">
              <div class="post-entry-1 border-bottom">
                <a href="single-post.html"><img src="assets/img/post-landscape-5.jpg" alt="" class="img-fluid"></a>
                <div class="post-meta"><span class="date">Business</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
                <h2 class="mb-2"><a href="single-post.html">11 Work From Home Part-Time Jobs You Can Do Now</a></h2>
                <span class="author mb-3 d-block">Jenny Wilson</span>
                <p class="mb-4 d-block">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Vero temporibus repudiandae, inventore pariatur numquam cumque possimus</p>
              </div>

              <div class="post-entry-1">
                <div class="post-meta"><span class="date">Business</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
                <h2 class="mb-2"><a href="single-post.html">5 Great Startup Tips for Female Founders</a></h2>
                <span class="author mb-3 d-block">Jenny Wilson</span>
              </div>
            </div>
            <div class="col-lg-8">
              <div class="post-entry-1">
                <a href="single-post.html"><img src="assets/img/post-landscape-7.jpg" alt="" class="img-fluid"></a>
                <div class="post-meta"><span class="date">Business</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
                <h2 class="mb-2"><a href="single-post.html">How to Avoid Distraction and Stay Focused During Video Calls?</a></h2>
                <span class="author mb-3 d-block">Jenny Wilson</span>
                <p class="mb-4 d-block">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Vero temporibus repudiandae, inventore pariatur numquam cumque possimus</p>
              </div>
            </div>
          </div>
        </div>
        <div class="col-md-3">
          <div class="post-entry-1 border-bottom">
            <div class="post-meta"><span class="date">Business</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
            <h2 class="mb-2"><a href="single-post.html">How to Avoid Distraction and Stay Focused During Video Calls?</a></h2>
            <span class="author mb-3 d-block">Jenny Wilson</span>
          </div>

          <div class="post-entry-1 border-bottom">
            <div class="post-meta"><span class="date">Business</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
            <h2 class="mb-2"><a href="single-post.html">17 Pictures of Medium Length Hair in Layers That Will Inspire Your New Haircut</a></h2>
            <span class="author mb-3 d-block">Jenny Wilson</span>
          </div>

          <div class="post-entry-1 border-bottom">
            <div class="post-meta"><span class="date">Business</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
            <h2 class="mb-2"><a href="single-post.html">9 Half-up/half-down Hairstyles for Long and Medium Hair</a></h2>
            <span class="author mb-3 d-block">Jenny Wilson</span>
          </div>

          <div class="post-entry-1 border-bottom">
            <div class="post-meta"><span class="date">Business</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
            <h2 class="mb-2"><a href="single-post.html">Life Insurance And Pregnancy: A Working Mom’s Guide</a></h2>
            <span class="author mb-3 d-block">Jenny Wilson</span>
          </div>

          <div class="post-entry-1 border-bottom">
            <div class="post-meta"><span class="date">Business</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
            <h2 class="mb-2"><a href="single-post.html">The Best Homemade Masks for Face (keep the Pimples Away)</a></h2>
            <span class="author mb-3 d-block">Jenny Wilson</span>
          </div>

          <div class="post-entry-1 border-bottom">
            <div class="post-meta"><span class="date">Business</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
            <h2 class="mb-2"><a href="single-post.html">10 Life-Changing Hacks Every Working Mom Should Know</a></h2>
            <span class="author mb-3 d-block">Jenny Wilson</span>
          </div>
        </div>
      </div>
    </div>
  </section><!-- End Business Category Section -->

  <!-- ======= Lifestyle Category Section ======= -->
  <section class="category-section">
    <div class="container" data-aos="fade-up">

      <div class="section-header d-flex justify-content-between align-items-center mb-5">
        <h2>Lifestyle</h2>
        <div><a href="category.html" class="more">See All Lifestyle</a></div>
      </div>

      <div class="row g-5">
        <div class="col-lg-4">
          <div class="post-entry-1 lg">
            <a href="single-post.html"><img src="assets/img/post-landscape-8.jpg" alt="" class="img-fluid"></a>
            <div class="post-meta"><span class="date">Lifestyle</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
            <h2><a href="single-post.html">11 Work From Home Part-Time Jobs You Can Do Now</a></h2>
            <p class="mb-4 d-block">Lorem ipsum dolor sit, amet consectetur adipisicing elit. Vero temporibus repudiandae, inventore pariatur numquam cumque possimus exercitationem? Nihil tempore odit ab minus eveniet praesentium, similique blanditiis molestiae ut saepe perspiciatis officia nemo, eos quae cumque. Accusamus fugiat architecto rerum animi atque eveniet, quo, praesentium dignissimos</p>

            <div class="d-flex align-items-center author">
              <div class="photo"><img src="assets/img/person-7.jpg" alt="" class="img-fluid"></div>
              <div class="name">
                <h3 class="m-0 p-0">Esther Howard</h3>
              </div>
            </div>
          </div>

          <div class="post-entry-1 border-bottom">
            <div class="post-meta"><span class="date">Lifestyle</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
            <h2 class="mb-2"><a href="single-post.html">The Best Homemade Masks for Face (keep the Pimples Away)</a></h2>
            <span class="author mb-3 d-block">Jenny Wilson</span>
          </div>

          <div class="post-entry-1">
            <div class="post-meta"><span class="date">Lifestyle</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
            <h2 class="mb-2"><a href="single-post.html">10 Life-Changing Hacks Every Working Mom Should Know</a></h2>
            <span class="author mb-3 d-block">Jenny Wilson</span>
          </div>

        </div>

        <div class="col-lg-8">
          <div class="row g-5">
            <div class="col-lg-4 border-start custom-border">
              <div class="post-entry-1">
                <a href="single-post.html"><img src="assets/img/post-landscape-6.jpg" alt="" class="img-fluid"></a>
                <div class="post-meta"><span class="date">Lifestyle</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
                <h2><a href="single-post.html">Let’s Get Back to Work, New York</a></h2>
              </div>
              <div class="post-entry-1">
                <a href="single-post.html"><img src="assets/img/post-landscape-5.jpg" alt="" class="img-fluid"></a>
                <div class="post-meta"><span class="date">Lifestyle</span> <span class="mx-1">&bullet;</span> <span>Jul 17th '22</span></div>
                <h2><a href="single-post.html">How to Avoid Distraction and Stay Focused During Video Calls?</a></h2>
              </div>
              <div class="post-entry-1">
                <a href="single-post.html"><img src="assets/img/post-landscape-4.jpg" alt="" class="img-fluid"></a>
                <div class="post-meta"><span class="date">Lifestyle</span> <span class="mx-1">&bullet;</span> <span>Mar 15th '22</span></div>
                <h2><a href="single-post.html">Why Craigslist Tampa Is One of The Most Interesting Places On the Web?</a></h2>
              </div>
            </div>
            <div class="col-lg-4 border-start custom-border">
              <div class="post-entry-1">
                <a href="single-post.html"><img src="assets/img/post-landscape-3.jpg" alt="" class="img-fluid"></a>
                <div class="post-meta"><span class="date">Lifestyle</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
                <h2><a href="single-post.html">6 Easy Steps To Create Your Own Cute Merch For Instagram</a></h2>
              </div>
              <div class="post-entry-1">
                <a href="single-post.html"><img src="assets/img/post-landscape-2.jpg" alt="" class="img-fluid"></a>
                <div class="post-meta"><span class="date">Lifestyle</span> <span class="mx-1">&bullet;</span> <span>Mar 1st '22</span></div>
                <h2><a href="single-post.html">10 Life-Changing Hacks Every Working Mom Should Know</a></h2>
              </div>
              <div class="post-entry-1">
                <a href="single-post.html"><img src="assets/img/post-landscape-1.jpg" alt="" class="img-fluid"></a>
                <div class="post-meta"><span class="date">Lifestyle</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
                <h2><a href="single-post.html">5 Great Startup Tips for Female Founders</a></h2>
              </div>
            </div>
            <div class="col-lg-4">

              <div class="post-entry-1 border-bottom">
                <div class="post-meta"><span class="date">Lifestyle</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
                <h2 class="mb-2"><a href="single-post.html">How to Avoid Distraction and Stay Focused During Video Calls?</a></h2>
                <span class="author mb-3 d-block">Jenny Wilson</span>
              </div>

              <div class="post-entry-1 border-bottom">
                <div class="post-meta"><span class="date">Lifestyle</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
                <h2 class="mb-2"><a href="single-post.html">17 Pictures of Medium Length Hair in Layers That Will Inspire Your New Haircut</a></h2>
                <span class="author mb-3 d-block">Jenny Wilson</span>
              </div>

              <div class="post-entry-1 border-bottom">
                <div class="post-meta"><span class="date">Lifestyle</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
                <h2 class="mb-2"><a href="single-post.html">9 Half-up/half-down Hairstyles for Long and Medium Hair</a></h2>
                <span class="author mb-3 d-block">Jenny Wilson</span>
              </div>

              <div class="post-entry-1 border-bottom">
                <div class="post-meta"><span class="date">Lifestyle</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
                <h2 class="mb-2"><a href="single-post.html">Life Insurance And Pregnancy: A Working Mom’s Guide</a></h2>
                <span class="author mb-3 d-block">Jenny Wilson</span>
              </div>

              <div class="post-entry-1 border-bottom">
                <div class="post-meta"><span class="date">Lifestyle</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
                <h2 class="mb-2"><a href="single-post.html">The Best Homemade Masks for Face (keep the Pimples Away)</a></h2>
                <span class="author mb-3 d-block">Jenny Wilson</span>
              </div>

              <div class="post-entry-1 border-bottom">
                <div class="post-meta"><span class="date">Lifestyle</span> <span class="mx-1">&bullet;</span> <span>Jul 5th '22</span></div>
                <h2 class="mb-2"><a href="single-post.html">10 Life-Changing Hacks Every Working Mom Should Know</a></h2>
                <span class="author mb-3 d-block">Jenny Wilson</span>
              </div>

            </div>
          </div>
        </div>

      </div> <!-- End .row -->
    </div>
  </section>

  @endsection