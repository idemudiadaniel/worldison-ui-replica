<?php
header('Location: /about', true, 302);
exit;
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <title>Our History - Worldison Academy</title>

    <?php include __DIR__ . '/../inc/header_public.php'; ?>

    <main class="main">

        <!-- =========================
             Page Title
        ========================== -->
        <div class="page-title" data-aos="fade">

            <div class="heading">

                <div class="container">

                    <div class="row justify-content-center text-center">

                        <div class="col-lg-8">

                            <h1>Our History</h1>

                            <p class="mb-0">
                                Learn how Worldison Academy was founded and how our commitment to practical education,
                                learner success, and professional excellence continues to shape everything we do.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

            <nav class="breadcrumbs">

                <div class="container">

                    <ol>

                        <li><a href="index.php">Home</a></li>

                        <li><a href="about.php">About</a></li>

                        <li class="current">Our History</li>

                    </ol>

                </div>

            </nav>

        </div>

        <!-- =========================
             Our History
        ========================== -->

        <section class="section about-us">

            <div class="container">

                <div class="row align-items-center gy-5">

                    <div class="col-lg-6" data-aos="fade-right">

                        <img src="assets/img/about-2.jpg"
                             class="img-fluid rounded"
                             alt="Worldison Academy History">

                    </div>

                    <div class="col-lg-6" data-aos="fade-left">

                        <div class="section-title text-start pb-3">

                            <h2>Our History</h2>

                        </div>

                        <p>

                            Worldison Academy was established from a clear recognition that many people are eager to
                            learn, grow, and work but often lack access to practical training that leads to real
                            opportunity. The academy was created to provide a learning environment where skills are
                            taught with purpose, demonstrated with care, and developed for real-world application.

                        </p>

                        <p>

                            From the outset, our vision was to build more than a classroom. We set out to establish a
                            professional training institution where learners receive relevant instruction, develop
                            practical competence, and gain the confidence needed to succeed in today's world.

                        </p>

                        <p>

                            As our academy continues to grow, our commitment remains unchanged. We continue to focus on
                            practical education, learner support, and professional certification because we believe
                            these elements create meaningful opportunities and lasting impact.

                        </p>

                    </div>

                </div>

            </div>

        </section>

        <!-- =========================
             Why We Exist
        ========================== -->

        <section class="section light-background">

            <div class="container">

                <div class="section-title">

                    <h2>Why Our Academy Exists</h2>

                    <p>Creating opportunities through practical education.</p>

                </div>

                <div class="row gy-4">

                    <div class="col-lg-4" data-aos="zoom-in">

                        <div class="icon-box text-center">

                            <i class="bi bi-lightbulb"></i>

                            <h4>Practical Learning</h4>

                            <p>

                                We believe education should create opportunity, not confusion. Our programs focus on
                                practical skills learners can confidently apply in real-world situations.

                            </p>

                        </div>

                    </div>

                    <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="100">

                        <div class="icon-box text-center">

                            <i class="bi bi-people"></i>

                            <h4>Learner Success</h4>

                            <p>

                                We equip young people and adults with practical skills, confidence, discipline, and
                                professional knowledge that supports employment, entrepreneurship, and personal growth.

                            </p>

                        </div>

                    </div>

                    <div class="col-lg-4" data-aos="zoom-in" data-aos-delay="200">

                        <div class="icon-box text-center">

                            <i class="bi bi-laptop"></i>

                            <h4>Flexible Learning</h4>

                            <p>

                                Through both online and offline learning, we make quality education accessible while
                                maintaining the same commitment to excellence.

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- =========================
             Training Approach
        ========================== -->

        <section class="section">

            <div class="container">

                <div class="section-title">

                    <h2>Our Training Approach</h2>

                    <p>Building confidence through practical experience.</p>

                </div>

                <div class="row gy-4">

                    <div class="col-md-6 col-lg-3">

                        <div class="icon-box">

                            <i class="bi bi-check-circle"></i>

                            <h5>Practical Demonstration</h5>

                            <p>
                                Learners observe, practice, and master skills through guided demonstrations.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="icon-box">

                            <i class="bi bi-person-workspace"></i>

                            <h5>Guided Learning</h5>

                            <p>
                                Step-by-step instruction, constructive feedback, and continuous improvement.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="icon-box">

                            <i class="bi bi-award"></i>

                            <h5>Professional Standards</h5>

                            <p>
                                We teach discipline, responsibility, communication, and attention to detail alongside technical skills.
                            </p>

                        </div>

                    </div>

                    <div class="col-md-6 col-lg-3">

                        <div class="icon-box">

                            <i class="bi bi-globe"></i>

                            <h5>Flexible Delivery</h5>

                            <p>
                                Learn online or offline while enjoying the same high-quality training experience.
                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </section>

        <!-- =========================
             FAQ
        ========================== -->

        <section class="section light-background">

            <div class="container">

                <div class="section-title">

                    <h2>Frequently Asked Questions</h2>

                </div>

                <div class="accordion" id="academyFaq">

                    <?php

                    $faqs = [

                        [
                            "What is Worldison Academy?",
                            "Worldison Academy is a professional training and certification institution providing practical skills development through online and offline learning."
                        ],

                        [
                            "Who can join Worldison Academy?",
                            "Our programs are open to young people, adults, entrepreneurs, school leavers, job seekers, and anyone interested in developing practical skills."
                        ],

                        [
                            "Do you offer online and offline training?",
                            "Yes. Learners can choose the learning option that best suits their schedule and location."
                        ],

                        [
                            "Do learners receive certification?",
                            "Yes. Eligible learners receive certification after successfully completing their programs."
                        ],

                        [
                            "What makes Worldison Academy different?",
                            "Our focus on practical training, learner support, professional standards, and flexible learning creates meaningful results."
                        ]

                    ];

                    foreach($faqs as $index => $faq):

                    ?>

                    <div class="accordion-item">

                        <h2 class="accordion-header">

                            <button class="accordion-button <?= $index ? 'collapsed' : '' ?>"
                                    type="button"
                                    data-bs-toggle="collapse"
                                    data-bs-target="#faq<?= $index ?>">

                                <?= htmlspecialchars($faq[0]) ?>

                            </button>

                        </h2>

                        <div id="faq<?= $index ?>"
                             class="accordion-collapse collapse <?= !$index ? 'show' : '' ?>"
                             data-bs-parent="#academyFaq">

                            <div class="accordion-body">

                                <?= htmlspecialchars($faq[1]) ?>

                            </div>

                        </div>

                    </div>

                    <?php endforeach; ?>

                </div>

            </div>

        </section>

        <!-- =========================
             CTA
        ========================== -->

        <section class="section">

            <div class="container text-center">

                <h2>Start Your Learning Journey Today</h2>

                <p class="mt-3">

                    Take the next step toward practical skills, recognized certification,
                    and personal growth with Worldison Academy.

                </p>

                <a href="courses.php" class="btn btn-primary btn-lg mt-3">

                    Browse Courses

                </a>

            </div>

        </section>

    </main>

    <?php include __DIR__ . '/../inc/footer_public.php'; ?>