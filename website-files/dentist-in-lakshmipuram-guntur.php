<?php include 'header.php'; ?>
<style>
    :root {
        --vision-blue: #0056b3;
        --vision-dark: #0a192f;
        --vision-gold: #FFD700;
        --vision-light: #f8f9fa;
    }

    .vision_hospital_section {
        font-family: 'Outfit', sans-serif;
        background-color: #ffffff;
        padding: 80px 0;
        color: var(--vision-dark);
    }

    /* Header Styling */
    .vision_badge {
        background: #6a2b5f;
        /* background: rgba(0, 86, 179, 0.1); */
        color: white;
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-block;
        margin-bottom: 15px;
    }

    .vision_main_title {
        font-family: 'Playfair Display', serif;
        font-size: 3rem;
        font-weight: 900;
        color: var(--vision-dark);
        margin-bottom: 25px;
        line-height: 1.2;
    }

    .vision_main_title span {
        color: #6a2b5f;
    }

    /* Service Card Styling */
    .vision_service_card {
        background: var(--vision-light);
        border: 2px dotted #6a2b5f;
        border-radius: 20px;
        padding: 30px;
        height: 100%;
        transition: all 0.3s ease;
        border-bottom: 4px solid transparent;

    }

    .vision_service_card:hover {
        transform: translateY(-10px);
        background: #ffffff;
        box-shadow: 0 15px 40px rgba(0, 0, 0, 0.1);
        border-bottom: 4px solid #6a2b5f;
    }

    .vision_icon_box {
        width: 60px;
        height: 60px;
        background: #6a2b5f;
        color: white;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 20px;
    }

    /* Why Choose Us Section */
    .vision_why_choose {
        background: #6a2b5f;
        color: white;
        border-radius: 30px;
        padding: 50px;
        margin-top: 60px;
    }

    .vision_list_item {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-bottom: 15px;
    }

    .vision_list_item i {
        color: #ffffff;
        font-size: 1.2rem;
    }

    /* CTA Button */
    .vision_cta_btn {
        background: #6a2b5f;
        color: white;
        padding: 15px 35px;
        border-radius: 50px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        transition: 0.3s;
        border: 2px solid var(--vision-blue);
    }

    .vision_cta_btn:hover {
        background: transparent;
        color: var(--vision-blue);
    }

    /* Image Wrapper */
    .vision_img_container {
        position: relative;
    }

    .vision_img_container img {
        border-radius: 30px;
        width: 100%;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
    }

    .vision_experience_tag {
        position: absolute;
        bottom: 30px;
        left: -20px;
        background: #6a2b5f;
        color: #ffffff;
        padding: 20px;
        border-radius: 15px;
        font-weight: 800;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    @media (max-width: 768px) {
        .vision_main_title {
            font-size: 2.2rem;
        }

        .vision_experience_tag {
            position: static;
            margin-top: 20px;
        }
    }
</style>

<section class="vision_hospital_section"><div class="container">
<div class="row align-items-center mb-5"><div class="col-lg-6"><span class="vision_badge"><i class="fas fa-map-marker-alt me-2"></i> Near Lakshmipuram, Guntur</span>
<h1 class="vision_main_title">Dental Care for <span>Lakshmipuram Patients</span>, Guntur</h1>
<p class="lead text-muted mb-4">Are you thinking about braces, aligners or a dental implant? These treatments need more than one visit, so a clinic that is easy to reach helps. Vision MultiSpeciality Dental Hospital is about 3 km by road from Lakshmipuram, in Ngo's Colony.</p>
<a href="tel:+919391457072" class="vision_cta_btn"><i class="fas fa-phone-alt me-2"></i> Call 93914 57072</a></div>
<div class="col-lg-6 mt-5 mt-lg-0"><div class="vision_img_container text-center"><img src="/assets/img/vision/dental_x_ray.png" alt="3D scan of the teeth and jaw, used to plan dental treatment"></div></div></div>
<div class="row g-4 mt-5"><div class="col-12 text-center mb-4"><h2 class="fw-bold">Treatments to Plan Ahead</h2><p class="text-muted">Start with a check-up and choose with your dentist.</p></div>
<div class="col-md-4"><a href="/clear-aligners-treatment-in-guntur"><div class="vision_service_card"><div class="vision_icon_box"><i class="fas fa-smile"></i></div><h3 class="h4 text-dark">Braces and Clear Aligners</h3><p class="text-muted small">For crooked teeth, gaps or a bite problem in teenagers and adults.</p></div></a></div>
<div class="col-md-4"><a href="/dental-implants-treatments-in-guntur"><div class="vision_service_card"><div class="vision_icon_box"><i class="fas fa-tooth"></i></div><h3 class="h4 text-dark">Dental Implants</h3><p class="text-muted small">To replace one or more missing teeth, when the gums and jawbone are healthy enough.</p></div></a></div>
<div class="col-md-4"><a href="/smile-designing-treatments-in-guntur"><div class="vision_service_card"><div class="vision_icon_box"><i class="fas fa-magic"></i></div><h3 class="h4 text-dark">Smile Designing and Veneers</h3><p class="text-muted small">For stained, chipped or uneven front teeth, planned to suit your face.</p></div></a></div></div>
<div class="vision_why_choose"><div class="row align-items-center"><div class="col-lg-6"><h2 class="mb-4">Your First Visit</h2>
<div class="vision_list_item"><i class="fas fa-check-circle"></i><span>Tell the dentist what you want to change.</span></div>
<div class="vision_list_item"><i class="fas fa-check-circle"></i><span>Your teeth and gums are checked, with an X-ray or scan if needed.</span></div>
<div class="vision_list_item"><i class="fas fa-check-circle"></i><span>You hear which treatments suit you and which do not.</span></div>
<div class="vision_list_item"><i class="fas fa-check-circle"></i><span>Ask how many visits you will need before you decide.</span></div></div>
<div class="col-lg-6 mt-4 mt-lg-0"><div class="p-4 border rounded-4"><h2 class="h4">Directions from Lakshmipuram</h2>
<p class="mb-2"><strong>Start:</strong> Take Lakshmipuram Main Road.</p>
<p class="mb-2"><strong>Turn:</strong> Turn towards Ngo's Colony. The full trip is about 3 km.</p>
<p class="mb-2"><strong>Arrive:</strong> The clinic is at Venkata Ramana Colony 5th Line Corner, on Ngo's Colony Main Road, opposite Prudhvi Pristine.</p>
<a href="https://www.google.com/maps/dir/?api=1&destination=Vision+MultiSpeciality+Dental+Hospital+Guntur&destination_place_id=ChIJOzIu5-h1SjoR3gJSewRSTsI" target="_blank" rel="noopener" class="vision_cta_btn mt-2">Open Google Maps</a></div></div></div></div>
<div class="row g-4 mt-5"><div class="col-12 text-center mb-4"><h2 class="fw-bold">Common Questions</h2></div>
<div class="col-md-4"><div class="vision_service_card"><h3 class="h5">How often do I visit for braces or aligners?</h3><p class="text-muted small">Braces are usually checked every few weeks. Aligner checks can be further apart. Your dentist will tell you the timing for your treatment.</p></div></div>
<div class="col-md-4"><div class="vision_service_card"><h3 class="h5">I lost a tooth years ago. Can I still get an implant?</h3><p class="text-muted small">Often yes, but the jawbone can become thin after a tooth is lost. An X-ray or CBCT scan shows whether there is enough bone.</p></div></div>
<div class="col-md-4"><div class="vision_service_card"><h3 class="h5">Are you open on Sunday?</h3><p class="text-muted small">Yes, from 9:30 AM to 2:00 PM. From Monday to Saturday we are open from 9:30 AM to 9:30 PM.</p></div></div></div>
<div class="mt-5 text-center"><iframe title="Map of Vision MultiSpeciality Dental Hospital, Guntur" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3829.416759153765!2d80.40892811086457!3d16.30163613310894!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a4a75e8e72e323b%3A0xc24e52047b5202de!2sVision%20MultiSpeciality%20Dental%20Hospital!5e0!3m2!1sen!2sin!4v1753944933567!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div></div></section>

<?php include('./footer.php'); ?>

<!-- Vendor JS Files -->
<script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
<script src="assets/vendor/aos/aos.js"></script>
<script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
<script src="assets/vendor/php-email-form/validate.js"></script>
<script src="assets/js/main.js"></script>

</body>
</html>
