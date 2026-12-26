<?php include 'header.php'; ?>

<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Playfair+Display:wght@700;900&display=swap" rel="stylesheet"> -->

<style>
    :root {
        --oldguntur-primary: #007bff;
        --oldguntur-dark: #1a1a1a;
        --oldguntur-accent: #ffd700;
        --oldguntur-bg: #f4f7f6;
    }

    .oldguntur_section {
        font-family: 'Outfit', sans-serif;
        background-color: var(--oldguntur-bg);
        padding: 80px 0;
    }

    /* Hero Styling */
    .oldguntur_hero_card {
        background: white;
        border-radius: 30px;
        overflow: hidden;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.05);
        padding: 50px;
    }

    .oldguntur_badge {
        background: #6a2b5f;
        /* background: rgba(0, 123, 255, 0.1); */
        color: white;
        padding: 8px 20px;
        border-radius: 50px;
        font-weight: 700;
        font-size: 0.85rem;
        text-transform: uppercase;
        margin-bottom: 20px;
        display: inline-block;
    }

    .oldguntur_title {
        font-family: 'Playfair Display', serif;
        font-size: 2.8rem;
        font-weight: 900;
        color: var(--oldguntur-dark);
        margin-bottom: 25px;
    }

    /* Service Icons */
    .oldguntur_service_box {
        background: #fff;
        border-radius: 20px;
        padding: 25px;
        transition: 0.3s;
        border: 1px solid #6a2b5f;
        height: 100%;
    }

    .oldguntur_service_box:hover {
        /* border-color: var(--oldguntur-primary); */
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
    }
.oldguntur_service_box  i{
    color: #6a2b5f !important;

}


    .oldguntur_icon {
        font-size: 2rem;
        color: var(--oldguntur-primary);
        margin-bottom: 15px;
        display: block;
    }

    /* Features Dark Section */
    .oldguntur_features {
        background: #6a2b5f;
        color: white;
        border-radius: 30px;
        padding: 60px;
        margin-top: 50px;
    }

    .oldguntur_feature_list {
        list-style: none;
        padding: 0;
    }

    .oldguntur_feature_list li {
        margin-bottom: 15px;
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .oldguntur_feature_list i {
        color: var(--oldguntur-accent);
    }

    /* CTA Button */
    .oldguntur_btn {
        background:#6a2b5f;
        color: white;
        padding: 15px 35px;
        border-radius: 50px;
        font-weight: 700;
        text-decoration: none;
        display: inline-block;
        transition: 0.3s;
    }

    .oldguntur_btn:hover {
        background: #0056b3;
        color: white;
        box-shadow: 0 10px 20px rgba(0, 123, 255, 0.3);
    }
    
    .fw-bold{
        color: #6a2b5f;
    }
</style>

<section class="oldguntur_section"><div class="container">
<div class="oldguntur_hero_card mb-5"><div class="row align-items-center"><div class="col-lg-7"><span class="oldguntur_badge">For Old Guntur Families</span>
<h1 class="oldguntur_title">Dental Care for <span style="color: #6a2b5f;">Old Guntur Patients</span></h1>
<p class="text-muted mb-4">Our clinic in Ngo's Colony is about 7 km by road from Old Guntur. Call before you start and tell us the problem, so that we can suggest a suitable time. This can save you an extra trip.</p>
<a href="tel:+919391457072" class="oldguntur_btn"><i class="fas fa-phone-alt me-2"></i> Call 93914 57072</a></div>
<div class="col-lg-5 text-center mt-4 mt-lg-0"><img src="/assets/img/old_guntur.png" alt="Vision MultiSpeciality Dental Hospital building in Ngo's Colony, Guntur" class="img-fluid rounded-4"></div></div></div>
<div class="row g-4 mt-4"><div class="col-12 text-center mb-3"><h2 class="fw-bold">Care for Parents, Children and Grandparents</h2><p class="text-muted">Family members can book their check-ups on the same day.</p></div>
<div class="col-md-4"><a href="/dentaldentures-treatments-in-guntur"><div class="oldguntur_service_box text-center"><i class="fas fa-teeth fa-2x mb-3"></i><h3 class="h5 fw-bold">Dentures</h3><p class="small text-muted">Full or partial dentures when many teeth are missing and eating is difficult.</p></div></a></div>
<div class="col-md-4"><a href="/dentalcrown-bridge-treatment-in-guntur"><div class="oldguntur_service_box text-center"><i class="fas fa-crown fa-2x mb-3"></i><h3 class="h5 fw-bold">Crowns and Bridges</h3><p class="small text-muted">A crown covers a weak tooth. A bridge fills the gap left by a missing tooth.</p></div></a></div>
<div class="col-md-4"><a href="/pediatric-dentist-treatments-in-guntur"><div class="oldguntur_service_box text-center"><i class="fas fa-child fa-2x mb-3"></i><h3 class="h5 fw-bold">Children's Dentistry</h3><p class="small text-muted">Check-ups, fillings and advice on brushing for your child.</p></div></a></div></div>
<div class="oldguntur_features"><div class="row align-items-center"><div class="col-lg-6"><h2 class="mb-4">Before You Travel</h2><ul class="oldguntur_feature_list">
<li><i class="fas fa-check-circle"></i><span>Call 93914 57072 and book a time.</span></li>
<li><i class="fas fa-check-circle"></i><span>Bring your medicine list, old X-rays and reports.</span></li>
<li><i class="fas fa-check-circle"></i><span>Tell us about diabetes, blood pressure, heart problems or blood thinners. Do not stop any medicine on your own.</span></li>
<li><i class="fas fa-check-circle"></i><span>Bringing a parent and a child? Ask for times close together.</span></li></ul></div>
<div class="col-lg-6 mt-4 mt-lg-0"><div class="bg-white p-4 rounded-4 text-dark"><h2 class="h5 fw-bold">Directions from Old Guntur</h2>
<p class="small mb-2"><strong>Start:</strong> One route is by Grand Trunk Road.</p>
<p class="small mb-2"><strong>Turn:</strong> Take Narasaraopet Road, then turn towards Ngo's Colony.</p>
<p class="small mb-2"><strong>Arrive:</strong> The clinic is at Venkata Ramana Colony 5th Line Corner, on Ngo's Colony Main Road, opposite Prudhvi Pristine.</p>
<a href="https://www.google.com/maps/dir/?api=1&destination=Vision+MultiSpeciality+Dental+Hospital+Guntur&destination_place_id=ChIJOzIu5-h1SjoR3gJSewRSTsI" target="_blank" rel="noopener" class="oldguntur_btn mt-2">Open Google Maps</a></div></div></div></div>
<div class="row g-4 mt-5"><div class="col-12 text-center mb-3"><h2 class="fw-bold">Common Questions</h2></div>
<div class="col-md-4"><div class="oldguntur_service_box"><h3 class="h5 fw-bold">Can my treatment be finished in one visit?</h3><p class="small text-muted">A check-up, cleaning or small filling often can. Dentures, crowns and root canals usually need more visits. Ask us when you call.</p></div></div>
<div class="col-md-4"><div class="oldguntur_service_box"><h3 class="h5 fw-bold">My old dentures are loose. Can you help?</h3><p class="small text-muted">Yes. Bring them with you. The dentist will check your gums and the dentures, and tell you if they can be adjusted or if you need new ones.</p></div></div>
<div class="col-md-4"><div class="oldguntur_service_box"><h3 class="h5 fw-bold">When should a child first see a dentist?</h3><p class="small text-muted">When the first tooth comes, or by the first birthday. Early visits help the dentist find problems when they are small.</p></div></div></div>
<div class="text-center mt-5"><iframe title="Map of Vision MultiSpeciality Dental Hospital, Guntur" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3829.416759153765!2d80.40892811086457!3d16.30163613310894!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a4a75e8e72e323b%3A0xc24e52047b5202de!2sVision%20MultiSpeciality%20Dental%20Hospital!5e0!3m2!1sen!2sin!4v1753944933567!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div></div></section>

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
