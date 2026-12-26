<?php include 'header.php'; ?>

<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet"> -->

<style>
    :root {
        --arundel-blue: #004a99;
        --arundel-accent: #6a2b5f;
        --arundel-dark: #111111;
        --arundel-bg: #fdfdfd;
    }

    .arundel_page_section {
        font-family: 'Outfit', sans-serif;
        background-color: var(--arundel-bg);
        padding: 80px 0;
        color: #333;
    }

    /* Badge & Titles */
    .arundel_badge {
        color: #6a2b5f;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 2px;
        font-size: 0.85rem;
        border-bottom: 2px solid var(--arundel-accent);
        display: inline-block;
        margin-bottom: 15px;
    }

    .arundel_title {
        font-family: 'Playfair Display', serif;
        font-size: 3rem;
        font-weight: 900;
        color: var(--arundel-dark);
        line-height: 1.2;
        margin-bottom: 25px;
    }

    .arundel_text_blue {
        color: #ffffff;
        /* color: var(--arundel-blue); */
    }

    .arundel_text_blue_section{
        color:#6a2b5f;
    }

    /* Service Grid Layout */
    .arundel_service_card {
        background: #fff;
        border: 1px solid #6a2b5f;
        border-radius: 15px;
        padding: 25px;
        text-align: center;
        transition: 0.3s all ease-in-out;
        height: 100%;
    }

    .arundel_service_card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0, 74, 153, 0.1);
        border-color: var(--arundel-blue);
    }

    .arundel_service_icon {
        width: 70px;
        height: 70px;
        line-height: 70px;
        background: #6a2b5f;
        /* background: rgba(0, 74, 153, 0.05); */
        color:white;
        /* color: var(--arundel-blue); */
        border-radius: 50%;
        font-size: 1.8rem;
        margin: 0 auto 20px;
        display: block;
    }

    /* Why Choose Us Dark Box */
    .arundel_features_box {
        background: #6a2b5f;
        /* background: var(--arundel-dark); */
        color: #fff;
        border-radius: 30px;
        padding: 50px;
        margin-top: 60px;
    }

    .arundel_feature_item {
        margin-bottom: 20px;
        display: flex;
        align-items: flex-start;
        gap: 15px;
    }

    .arundel_feature_item i {
        /* color: var(--arundel-accent); */
        color: white;
        font-size: 1.2rem;
        margin-top: 5px;
    }

    /* Directions / Navigation Styling */
    .arundel_nav_card {
        background: #fff;
        border-radius: 20px;
        padding: 30px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    }

    .arundel_nav_step {
        border-left: 2px dashed var(--arundel-blue);
        padding-left: 25px;
        position: relative;
        margin-bottom: 20px;
    }

    .arundel_nav_step::before {
        content: '\f3c5';
        font-family: 'Font Awesome 5 Free';
        font-weight: 900;
        position: absolute;
        left: -12px;
        top: 0;
        background: #fff;
        color: var(--arundel-blue);
    }

    /* CTA Button */
    .arundel_btn_call {
        background: #6a2b5f;
        /* background: var(--arundel-blue); */
        color: #fff;
        padding: 15px 40px;
        border-radius: 50px;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 10px;
        transition: 0.3s;
    }

    .arundel_btn_call:hover {
        background: var(--arundel-dark);
        color: var(--arundel-accent);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
    }

    @media (max-width: 768px) {
        .arundel_title {
            font-size: 2.2rem;
        }
    }
    .fw-bold{
        color: #6a2b5f;
    }

    .fw-bold-section{
        color: white;
    }
</style>

<section class="arundel_page_section"><div class="container">
<div class="row align-items-center mb-5"><div class="col-lg-7"><span class="arundel_badge">Near Arundelpet, Guntur</span>
<h1 class="arundel_title">Dental Care for <span class="arundel_text_blue_section">Arundelpet Patients</span>, Guntur</h1>
<p class="lead mb-4 text-muted">Vision MultiSpeciality Dental Hospital is in Ngo's Colony, about 4 km by road from Arundelpet. Dr. Abhilash and Dr. Latha Sree see adults and children here. We are open until 9:30 PM from Monday to Saturday, so you can come after work or college.</p>
<a href="tel:+919391457072" class="arundel_btn_call"><i class="fas fa-phone-alt"></i> Call 93914 57072</a></div>
<div class="col-lg-5 mt-5 mt-lg-0"><img src="/assets/img/equipment_arundelpet-guntur.png" alt="Dental chair and treatment unit" class="img-fluid rounded-4 shadow-lg"></div></div>
<div class="row g-4 mt-5"><div class="col-12 text-center mb-4"><h2 class="arundel_title">Help for Tooth Pain and Damaged Teeth</h2><p class="text-muted">A check-up shows which of these you need.</p></div>
<div class="col-md-4"><a href="/root-canal-treatments-in-guntur"><div class="arundel_service_card"><span class="arundel_service_icon"><i class="fas fa-tooth"></i></span><h3 class="h5 fw-bold">Root Canal Treatment</h3><p class="small text-muted">For a deep cavity, an infection or pain that keeps coming back. The aim is to save your natural tooth.</p></div></a></div>
<div class="col-md-4"><a href="/wisdom-tooth-removel-treatments-in-guntur"><div class="arundel_service_card"><span class="arundel_service_icon"><i class="fas fa-notes-medical"></i></span><h3 class="h5 fw-bold">Tooth and Wisdom Tooth Removal</h3><p class="small text-muted">For a tooth that cannot be saved, or a wisdom tooth that hurts or has no space.</p></div></a></div>
<div class="col-md-4"><a href="/teeth-fillings-in-guntur"><div class="arundel_service_card"><span class="arundel_service_icon"><i class="fas fa-fill-drip"></i></span><h3 class="h5 fw-bold">Teeth Fillings</h3><p class="small text-muted">For a small cavity, a chipped tooth or an old filling that has broken.</p></div></a></div></div>
<div class="arundel_features_box"><div class="row"><div class="col-lg-6"><h2 class="text-white mb-4">Tooth Pain? Do This First</h2>
<div class="arundel_feature_item"><i class="fas fa-check-circle"></i><span>Call us and say where it hurts and since when.</span></div>
<div class="arundel_feature_item"><i class="fas fa-check-circle"></i><span>Rinse gently with warm salt water. Do not place a tablet on the gum, because it can burn the skin inside your mouth.</span></div>
<div class="arundel_feature_item"><i class="fas fa-check-circle"></i><span>Bring old X-rays and a list of your medicines.</span></div>
<div class="arundel_feature_item"><i class="fas fa-check-circle"></i><span>Swelling with fever, or trouble breathing or swallowing, is an emergency. Go to a hospital emergency department at once.</span></div></div>
<div class="col-lg-6"><div class="arundel_nav_card text-dark h-100"><h2 class="h4 fw-bold mb-4 text-center">Directions from Arundelpet</h2>
<div class="arundel_nav_step"><strong>Start:</strong> Go towards Ring Road and join Lakshmipuram Main Road.</div>
<div class="arundel_nav_step"><strong>Turn:</strong> Follow Lakshmipuram Main Road, then turn towards Ngo's Colony.</div>
<div class="arundel_nav_step"><strong>Arrive:</strong> The clinic is at Venkata Ramana Colony 5th Line Corner, on Ngo's Colony Main Road, opposite Prudhvi Pristine.</div>
<div class="text-center mt-3"><a href="https://www.google.com/maps/dir/?api=1&destination=Vision+MultiSpeciality+Dental+Hospital+Guntur&destination_place_id=ChIJOzIu5-h1SjoR3gJSewRSTsI" target="_blank" rel="noopener" class="arundel_btn_call">Open Google Maps</a></div></div></div></div></div>
<div class="row g-4 mt-5"><div class="col-12 text-center mb-4"><h2 class="arundel_title">Common Questions</h2></div>
<div class="col-md-4"><div class="arundel_service_card text-start"><h3 class="h5 fw-bold">Is the clinic in Arundelpet?</h3><p class="small text-muted">No. It is in Venkata Ramana Colony, on Ngo's Colony Main Road, about 4 km by road from Arundelpet.</p></div></div>
<div class="col-md-4"><div class="arundel_service_card text-start"><h3 class="h5 fw-bold">Can I come in the evening?</h3><p class="small text-muted">Yes. We are open from 9:30 AM to 9:30 PM, Monday to Saturday, and from 9:30 AM to 2:00 PM on Sunday. Please book first, because evenings can be busy.</p></div></div>
<div class="col-md-4"><div class="arundel_service_card text-start"><h3 class="h5 fw-bold">Will a painful tooth be removed?</h3><p class="small text-muted">Not always. Many painful teeth can be treated with a filling or a root canal. The dentist decides after checking the tooth and an X-ray.</p></div></div></div>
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
