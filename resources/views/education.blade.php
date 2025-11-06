 @include('header')
@include('navbar')
<section id="about" class="about section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Military Courses</h2>
        <p style="text-align:justify" class="typewriter" id="tw"></p>
        <!-- <p class="typewriter" id="tw"></p> -->
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 justify-content-center">
          <hr>
          <div class="col-lg-8 content">
            <div class="row">
              <div class="col-lg-12">
                <ul>
                  <li><i class="bi bi-chevron-right"></i> <strong>Sub-Lieutenant Technical Course at NNS QUORRA</strong> <span>1994</span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>Junior Staff Courses at the Armed Forces Command and Staff College Jaji</strong> <span>2001</span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>Officers’ Long Course (OLC XII) at NNS QUORRA Apapa Lagos</strong> <span>2003</span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>Senior Staff Courses at the Armed Forces Command and Staff College Jaji</strong> <span>2005</span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>United Nations Military Observer Course in Tanzania </strong> <span>2019</span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>National Defence College (NDC) Abuja as a member of NDC Course 23</strong> <span>2014</span></li>
                </ul>
              </div>
              
            </div>
           
          </div>
          <div class="col-lg-4">
            <img src="assets/img/cns1.jpeg" class="img-fluid" style="border: 2px solid; border-radius: 4px;">
          </div>
        </div>

      </div>

    </section><!-- /About Section -->
     @include('footer')

     <script>
const el = document.getElementById("tw");
const text = "The newly appointed CNS is an Above Water Warfare (AWW) specialist officer who has attended several military courses at home and abroad including the Sub-Lieutenant Technical Course at NNS QUORRA in 1994, the Junior and Senior Staff Courses at the Armed Forces Command and Staff College Jaji in 2001 and 2005 respectively. From January to December 2003, he attended the Officers’ Long Course (OLC XII) at NNS QUORRA Apapa Lagos specializing in Above Water Warfare. Rear Admiral Abbas also attended the United Nations Military Observer Course in Tanzania in 2009 and in 2014 he graduated from the prestigious National Defence College (NDC) Abuja as a member of NDC Course 23.";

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