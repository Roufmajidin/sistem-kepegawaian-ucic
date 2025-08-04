<html><head>
    <title>Resume</title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
    <meta name="viewport" content="width=device-width, initial-scale=1">

<link href="{{asset('assets/css/custome.css')}}" rel="stylesheet">
<link href="https://fonts.googleapis.com/css?family=Lato:400,700,900" rel="stylesheet">
       <meta name="language" content="English">
          <meta charset="utf-8">
          <meta http-equiv="X-UA-Compatible" content="IE=edge">
          <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
          <meta property="og:locale" content="en_US">
          <meta property="og:type" content="website">

          <meta name="description" content="Are you looking for creative Website Design Company in Delhi? Get user friendly professional and E-commerce web development services. Join the innovators.">



      <meta name="keywords" content="web designing Delhi, website design Delhi, web Design Company in Delhi, web designing companies in Delhi, md aqil">


      <meta property="og:title" content="Are you looking for creative Website Design Company in Delhi? Get user friendly professional and E-commerce web development services.">

      <meta property="og:description" content="Are you looking for creative Website Design Company in Delhi? Get user friendly professional and E-commerce web development services. Join the innovators.
    ">
      <meta property="og:url" content="https://mdaqil.tk/">

      <meta property="og:image" content="https://mdaqil.tk/img/main-screen.jpg">





    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script type="text/javascript" async="" src="https://www.google-analytics.com/analytics.js"></script><script async="" src="https://www.googletagmanager.com/gtag/js?id=UA-111268069-2"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'UA-111268069-2');
    </script>

</head>


  <body>

  <div class="resmue-container">
      <nav>
      <a href="index.html">Home</a>
      <a href="#" onclick="print()">Print</a>
    </nav>
<div style="display: flex;">
  <aside>
    <section class="text-center" style="padding:0">
      <img class="porfile-pic" src="img/designer.jpeg" alt="">
      <h2 style="margin-bottom: 5px">{{$dosen->nama}}</h2>
      <small class="text-muted">{{$dosen->gelar_depan}}. {{$dosen->nama}} {{$dosen->gelar_belakang}}</small>
      <p class="text-muted">
         <small>
        <b>Phone:</b> {{$dosen->no_hp}}</small>
      </p>
     <p class="text-muted">
        <small>
        <b>Email:</b> {{$dosen->email}}

        </small>
     </p>


    </section>
    <!-- <section>
      <h3 class="line-title center">About Me</h3>
      <p class="read">Computers have been my passion from ever. I could spend hours learning about coding and designing. However, this passion got wings when I grabbed a job as a UI/UX designer and developer. Though money cannot be totally ignored, even if it wasn’t there, I couldn’t be separated from designing and coding. I think I can totally relate to how -->
</p>
    <!-- </section>
     <section> -->
        <!-- <h3 class="line-title center">Skills</h3>
        <ul class="skill-list">
                    <li>HTML</li>
                    <li>CSS</li>
                    <li>SASS</li>
                    <li>JavaScript</li>
                    <li>jQuery</li>
                    <li>AJAX</li>
                    <li>Bootstrap</li>
                    <li>Materialize</li>
                    <li>Wordpress</li>
                   <li>Photoshop</li>
                   <li>Illustrator</li>
                   <li>adobe premiere pro</li>

                         <li> CSS3 Keyframe</li>
                      <li>
                      Greensock/GSAP
                      </li>
                      <li>SVG and Canvas</li>
                      <li> Animate.css, wow.js, scrollMagic</li>

                      <li>
                        <b>Understanding</b> of (PHP, MYSQL, Gulp)
                      </li>

                  </ul>

      </section>
      <section>
          <h3 class="line-title center">Education</h3>
        <p class="read">
          R. B. Jalan College, Mithila University
          Darbhanga, Bihar
          Bachelor of Arts
          Pursuing B.A. at Mithila University.
        </p> -->

      </section>
  </aside>
  <main>
    <!-- <section>
          <h3 class="line-title">Objective</h3>
      <article class="flex-group">

        <div class="full">

          <p class="read">I want to execute my ideas through my designing skills for benefit of my company. I have intuitive knowledge of designing which will help me to grow my career with my company.</p>
        </div>
      </article>
    </section> -->
      <section>

      <h3 class="line-title">Pendidikan <small class="text-muted"></small></h3>

      @foreach ($dosen_pendidikan as $dosen )
      <article class="flex-group">

        <div class="short">
          <h4>{{$dosen->jenjang_pendidikan}}</h4>
          <p>
            <!-- UCIC -->
             {{$dosen->nama_perguruan}}
         </p><hr>
         <small>{{$dosen->tahun_masuk}} - {{$dosen->tahun_lulus}}

         </small>
        <p></p>
        </div>

        <div class="full">
          <a href="http://edunuts.com">{{$dosen->program_studi}}</a>
          <p class="read" >
       Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum.


        </p>
        </div>
      </article>

      @endforeach



      </article>

    </section>



      <section>
     </section>


  </main>
</div>

  </div>
