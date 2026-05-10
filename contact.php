<!doctype html>
<html>

<head>
    <title> Restaurant </title>
    <?php require_once('includes/site-master.php'); ?>
</head>

<body class="home-page">
    <?php require_once('includes/header.php'); ?>
    <main index>
        <section class="all_banner">
            <div class="contain">
                <div class="cntnt_b">
                    <h1>Kontaktieren Sie uns</h1>
                    <p>Wir sind für Sie da. Rufen Sie uns an, schreiben Sie uns eine E-Mail oder nutzen Sie einfach das
                        Kontaktformular.</p>
                </div>
                <div class="image">
                    <img src="assets/images/m-images/con1.png" alt="">
                </div>
            </div>
        </section>
        <!-- === sec_contact ==== -->
        <section class="sec_contact">
            <div class="contain">
                <div class="flex">
                    <div class="col1">
                        <div class="inner">
                            <div class="sec_heading">
                                <h2>Kontakt & Reservationen</h2>
                                <p>Kapitalisieren Sie 24/7-Communities vollständig durch standardkonforme
                                    Kennzahlen.</p>
                            </div>
                            <ul>
                                <li>
                                    <div class="image">
                                        <img src="<?= $baseurl ?>assets/images/c-1.png" alt="">
                                    </div>
                                    <div class="content">
                                        <h6>Telefonnummer & E-Mail</h6>
                                        <a href="">+(310) 2591 21563</a>
                                        <a href="">help-delish@gmail.com</a>
                                    </div>
                                </li>
                                <li>
                                    <div class="image">
                                        <img src="<?= $baseurl ?>assets/images/c-2.png" alt="">
                                    </div>
                                    <div class="content">
                                        <h6>Unsere Büroadresse</h6>
                                        <p>258 Dancing Street, Miland Line,
                                            HUYI 21563, NewYork</p>
                                    </div>
                                </li>
                                <li>
                                    <div class="image">
                                        <img src="<?= $baseurl ?>assets/images/c-3.png" alt="">
                                    </div>
                                    <div class="content">
                                        <h6>Offizielle Arbeitszeiten</h6>
                                        <p>7:00am - 6:00pm ( Mon - Fri )
                                            Sat, Sun & <span>Holiday Closed</span></p>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                    <div class="col2">
                        <div class="inner">
                            <div class="top">
                                <h3>Unsere Speisekarte</h3>
                                <p>Genießen Sie saisonale Spezialitäten und klassische Gerichte – frisch zubereitet
                                    mit
                                    Liebe zur Region.</p>
                            </div>
                            <form action="">
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="txtGrp">
                                            <input type="text" name="" class="input" placeholder="Your Name">
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="txtGrp">
                                            <input type="text" name="" class="input" placeholder="Email">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="txtGrp">
                                            <input type="text" name="" class="input" placeholder="Subject">
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="txtGrp">
                                            <textarea name="" id="" placeholder="Type Your Message"
                                                class="input"></textarea>
                                        </div>
                                    </div>
                                    <div class="col-md-12">
                                        <div class="bTn">
                                            <button class="site_btn">Submit Message <i
                                                    class="fa fa-arrow-right"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="mapouter">
                    <div class="gmap-canvas">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m14!1m12!1m3!1d27043.830675206034!2d72.67744404999999!3d32.083341999999995!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!5e0!3m2!1sen!2s!4v1655893163309!5m2!1sen!2s"
                            width="100%" height="600" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
            </div>

        </section>
    </main>

    <?php require_once('includes/footer.php'); ?>

</body>

</html>