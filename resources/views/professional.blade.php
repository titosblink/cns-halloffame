 @include('header')
@include('navbar')
<section id="about" class="about section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Promotions</h2>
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
const text = "The newly appointed CNS is a thoroughbred professional Seaman Executive Officer who rose through all the ranks in NN before his appointment. He became a Midshipman on 18 September 1992. By September 1996, 2001 and 2006 respectively he was promoted to the ranks of Lieutenant, Lieutenant-Commander and Commander. He became a Navy Captain in September 2011, a Commodore in 2016 and a Rear Admiral on 10 September 2020.";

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