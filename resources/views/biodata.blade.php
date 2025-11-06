 @include('header')
@include('navbar')
<section id="about" class="about section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Bio Data</h2>
        <p style="text-align:justify" class="typewriter" id="tw"></p>
        <!-- <p class="typewriter" id="tw"></p> -->
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 justify-content-center">
          <div class="col-lg-4">
            <img src="assets/img/cns.jpeg" class="img-fluid" style="border: 2px solid; border-radius: 4px;">
          </div>
          <div class="col-lg-8 content">
            <div class="row">
              <div class="col-lg-6">
                <ul>
                  <li><i class="bi bi-chevron-right"></i> <strong>Date of Birth:</strong> <span>20 Sep 1969</span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>State of Origin:</strong> <span>Kano State</span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>Course:</strong> <span>40RC</span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>Commisioned:</strong> <span>10 Sep 1993</span></li>
                </ul>
              </div>
              
            </div>
           
          </div>
        </div>

      </div>

    </section><!-- /About Section -->
     @include('footer')

     <script>
const el = document.getElementById("tw");
const text = "Vice Admiral Idi Abbas was born on 20 September 1969 in and hails from Nassarawa LGA of Kano State. He enlisted into the Nigerian Defence Academy (NDA) on 12 September 1987 and was commissioned Sub-Lieutenant on 10 September 1993 as a member of NDA 40 Regular Course with a Bachelor’s Degree in Chemistry. The newly appointed Chief of the Naval Staff began his early education at Gwagwarwa Primary School Kano, then proceeded to Airforce Military School Jos from 1981 – 1986 before his admission to NDA into 1987.";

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