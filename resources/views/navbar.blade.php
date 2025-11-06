<body class="index-page">

  <header id="header" class="header dark-background d-flex flex-column" style="border: 3px solid gold; border-radius: 8px;">
    <i class="header-toggle d-xl-none bi bi-list"></i>

    <div class="profile-img">
      <img src="assets/img/navylogo.png" alt="" class="img-fluid rounded-circle">
    </div>

    <a href="#" class="logo d-flex align-items-center justify-content-center">
      <!-- Uncomment the line below if you also wish to use an image logo -->
      <!-- <img src="assets/img/logo.png" alt=""> -->
      <h1 class="sitename">V Adm Idi Abbas</h1>
    </a>
<center><h5 style="font-size:11px">AM GSS DGSM psc fdc MSc MNIM</h5><center>
    <div class="social-links text-center">
      <i class="bi bi-star-fill" style="color: gold;"></i>
      <i class="bi bi-star-fill" style="color: gold;"></i>
      <i class="bi bi-star-fill" style="color: gold;"></i>
    </div>

    <nav id="navmenu" class="navmenu" >
  <ul>
    <li>
      @if($v=="1")
         <a href="/" class="active"><i class="bi bi-house navicon"></i>Home</a>
      @else
         <a href="/"><i class="bi bi-house navicon"></i>Home</a>
      @endif
    </li>
    <li>
      @if($v=="2")
         <a href="/biodata" class="active"><i class="bi bi-person navicon"></i> Biodata</a>
      @else
         <a href="/biodata"><i class="bi bi-person navicon"></i> Biodata</a>
      @endif
    </li>
    <li>
      @if($v=="3")
         <a href="/education" class="active"><i class="bi bi-file-earmark-text navicon"></i> Military Courses</a>
      @else
         <a href="/education"><i class="bi bi-file-earmark-text navicon"></i> Military Courses</a>
      @endif
    </li>
    <li>
      @if($v=="4")
         <a href="/personnal" class="active"><i class="bi bi-card-checklist navicon"></i>Appointment Held</a>
      @else
         <a href="/personnal"><i class="bi bi-card-checklist navicon"></i>Appointment Held</a>
      @endif
    </li>
    <li>
      @if($v=="5")
         <a href="/professional" class="active"><i class="bi bi-graph-up navicon"></i> Promotion</a>
      @else
         <a href="/professional"><i class="bi bi-graph-up navicon"></i> Promotion</a>
      @endif
    </li>
    <li>
      @if($v=="6")
         <a href="/honours" class="active"><i class="bi bi-award navicon"></i> Honours</a>
      @else
         <a href="/honours"><i class="bi bi-award navicon"></i> Honours</a>
      @endif
    </li>
    <li>
      @if($v=="7")
         <a href="/gallery" class="active"><i class="bi bi-images navicon"></i> Gallery</a>
      @else
         <a href="/gallery"><i class="bi bi-images navicon"></i> Gallery</a>
      @endif
    </li>
  </ul>
</nav>
<!-- <hr> -->
<!-- <center><h5 style="font-size:8px">Designed by OC Aluu</h5><center> -->


  </header>
  <main class="main">