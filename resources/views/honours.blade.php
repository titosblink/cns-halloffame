 @include('header')
@include('navbar')
<section id="about" class="about section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Honours</h2>
        <p style="text-align:justify" class="typewriter" id="tw"></p>
        <!-- <p class="typewriter" id="tw"></p> -->
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 justify-content-center">
          
          <div class="col-lg-12 content">
            <div class="row">
              
            </div>
           
          </div>
          
        </div>

      </div>

    </section><!-- /About Section -->
     @include('footer')

     <script>
const el = document.getElementById("tw");
const text = "In the course of his distinguished career, Vice Admiral Idi Abbas has earned many prestigious awards including: \n\nPassed Staff Course (psc) \n\nFellow Defence College (fdc) \n\nForces Service Star (fss) \n\nMeritorious Service Star (MSS) \n\nDistinguished Service Star (DSS) \n\nGrand Service Star (GSS) \n\nDefence General Staff Medal (DGSM) \n\nHe is a member of the Nigerian Institute of Management (NIM) and International Institute of Professional Security (IIPS).";

let i = 0;
function type() {
  if (i < text.length) {
    el.textContent += text.charAt(i);
    i++;
    setTimeout(type, 50); // typing speed (ms per character)
  }
}
type();
</script>