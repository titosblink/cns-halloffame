 @include('header')
@include('navbar')
<section id="about" class="about section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Appointments Held</h2>
        <p style="text-align:justify" class="typewriter" id="tw"></p>
        <!-- <p class="typewriter" id="tw"></p> -->
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 justify-content-center">
          
          <div class="col-lg-12 content">
            <div class="row">
              <!-- <div class="col-lg-12">
                <ul>
                  <li><i class="bi bi-chevron-right"></i> <strong>Commissioned into the Nigerian Navy</strong> <span>1993</span></li>
<li><i class="bi bi-chevron-right"></i> <strong>Served as Watch-Keeping Officer onboard NNS ARADU, NNS DAMISA, and NNS AYAM</strong> <span>1993–1998</span></li>
<li><i class="bi bi-chevron-right"></i> <strong>Naval Assistant to the Deputy Commandant, Armed Forces Command and Staff College (AFCSC), Jaji</strong> <span>1998</span></li>
<li><i class="bi bi-chevron-right"></i> <strong>Underwent Mandatory Military Courses; Returned to NNS DAMISA intermittently as Watch-Keeping Officer</strong> <span>1999–2002</span></li>
<li><i class="bi bi-chevron-right"></i> <strong>Staff Officer III, Marine Services, Naval Headquarters (NHQ)</strong> <span>January 2004</span></li>
<li><i class="bi bi-chevron-right"></i> <strong>Gunnery Officer, NNS OHUE</strong> <span>2006</span></li>
<li><i class="bi bi-chevron-right"></i> <strong>Instructor, NNS QUORRA</strong> <span>2007</span></li>
<li><i class="bi bi-chevron-right"></i> <strong>Commanding Officer, Burma Battalion, Nigerian Defence Academy (NDA)</strong> <span>2008</span></li>
<li><i class="bi bi-chevron-right"></i> <strong>Base Administrative Officer, NNS PATHFINDER</strong> <span>2010</span></li>
<li><i class="bi bi-chevron-right"></i> <strong>Naval Contingent Commander, Joint Task Force Operation SAFE HAVEN</strong> <span>2012</span></li>
<li><i class="bi bi-chevron-right"></i> <strong>Maritime Guard Commander (MGC), Nigerian Maritime Administration and Safety Agency (NIMASA)</strong> <span>2015</span></li>
<li><i class="bi bi-chevron-right"></i> <strong>Commander Task Group (CTG), Nigerian Navy Operation Tsare-Teku</strong> <span>2017</span></li>
<li><i class="bi bi-chevron-right"></i> <strong>Command Administrative Officer (CAO), Central Naval Command (CNC)</strong> <span>2018</span></li>
<li><i class="bi bi-chevron-right"></i> <strong>Chief Staff Officer (CSO), Central Naval Command (CNC)</strong> <span>2019</span></li>
<li><i class="bi bi-chevron-right"></i> <strong>Commander, NNS VICTORY, Calabar</strong> <span>2020</span></li>
<li><i class="bi bi-chevron-right"></i> <strong>Flag Officer Commanding (FOC), Central Naval Command (CNC)</strong> <span>2022</span></li>
<li><i class="bi bi-chevron-right"></i> <strong>Chief of Naval Safety and Standards (CNASS), Naval Headquarters (NHQ)</strong> <span>July 2023</span></li>
<li><i class="bi bi-chevron-right"></i> <strong>Chief of Defence Civil-Military Relations (CDCMR), Defence Headquarters (DHQ)</strong> <span>February 2024</span></li>
<li><i class="bi bi-chevron-right"></i> <strong>Senior Research Fellow, Nigerian Army Heritage Centre</strong> <span>January 2025</span></li>
<li><i class="bi bi-chevron-right"></i> <strong>Appointed 25th Chief of Naval Staff, Nigerian Navy</strong> <span>2025</span></li>

                </ul>
              </div>
               -->
            </div>
           
          </div>
          
        </div>

      </div>

    </section><!-- /About Section -->
     @include('footer')

     <script>
const el = document.getElementById("tw");
const text = "The newly appointed CNS has held several appointments in the Nigerian Navy. After his commissioning in 1993, he served onboard various NN ships as a Watch-Keeping Officer. Some of the ships include; NNS ARADU, NNS DAMISA and NNS AYAM. Vice Admiral Idi Abbas later served as Naval Assistant to the Deputy Commandant of Armed Forces Command and Staff College Jaji in 1998. Between 1999 and 2002, he underwent Mandatory Military courses and retuned to NNS DAMISA intermittently as a Watch-Keeping Officer. In January 2004, he was appointed Staff Officer III, Marine Services at Naval Headquarters (NHQ) and later Gunnery Officer NNS OHUE in 2006. In 2007, he became an instructor at NNS QUORRA and in 2008, he was appointed Commanding Officer Burma Battalion of NDA. \n\nVice Admiral Abbas later served as Base Administrative Officer of NNS PATHFINDER and Naval contingent Commander of Joint Task Force Operation SAFE HAVEN in 2010 and 2012 respectively. He was the Maritime Guard Commander (MGC) of NIMASA in 2015 and Commander Task Group (CTG) of NN Operation Tsare-Teku in 2017. Between 2018 and 2022, Vice Admiral Idi Abbas steadily climbed the ladder of appointments in Central Naval Command first as the Command Admin Officer (CAO) then as the Chief Staff Officer (CSO) culminating in his appointment as Flag Officer Commanding (FOC CNC) of Central Naval Command and within this period, he also served as Commander NNS VICTORY, Calabar in 2020. In July 2023, he was appointed Chief of Naval Safety and Standard (CNASS) at NHQ and in February 2024, he became the Chief of Defence Civil Military Relations (CDCMR) and Defence Headquarters (DHQ). In January 2025, Vice Admiral Abbas was deployed to the Nigerian Army Heritage Centre as a Senior Research Fellow, the appointment he held before his elevation to the post of 25th Chief of Naval Staff, Nigerian Navy.";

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