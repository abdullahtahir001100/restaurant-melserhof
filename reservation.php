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
                    <h1>Tisch reservieren</h1>
                    <p>Planen Sie Ihren Besuch ganz einfach online – schnell, bequem & verbindlich.</p>
                </div>
                <div class="image">
                    <img src="assets/images/m-images/res1.png" alt="">
                </div>
            </div>
        </section>
            <!-- === sec_contact ==== -->
            <section class="sec_contact sec_reserve">
                <div class="contain">
                    <div class="flex">
                        <div class="col2">
                            <div class="inner">
                                <div class="top">
                                    <h2>Speisengalerie-Beiträge</h2>
                                    <p>Entdecken Sie unsere beliebtesten kulinarischen Highlights.</p>
                                </div>
                                <form action="">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="txtGrp">
                                                <input type="text" name="" class="input"
                                                    placeholder="Vollständiger Name">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="txtGrp">
                                                <input type="text" name="" class="input" placeholder="E-Mail-Adresse">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="txtGrp">
                                                <input type="text" name="" class="input" placeholder="Telefonnummer">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="txtGrp">
                                                <input type="text" name="" class="input datepicker "
                                                    placeholder="Datum & Uhrzeit">
                                                <div class="icons">
                                                    <img src="<?= $baseurl ?>assets/images/calender.png" alt="">
                                                </div>
                                            </div>
                                        </div>
                                        <!-- <div class="col-md-6">
                                            <div class="txtGrp">
                                                <select name="" id="" class="input">
                                                    <option value="1">Personenanzahl</option>
                                                    <option value="2">01</option>
                                                    <option value="3">08</option>
                                                    <option value="4">12</option>
                                                </select>
                                            </div>
                                        </div> -->

                                        <div class="col-md-12">
                                            <div class="txtGrp">
                                                <input type="text" name="" class="input" placeholder="Anzahl der Gäste">
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="txtGrp">
                                                <textarea name="" id="" placeholder="Nachricht / Wunsch"
                                                    class="input"></textarea>
                                            </div>
                                        </div>
                                        <div class="col-md-12">
                                            <div class="bTn">
                                                <button class="site_btn">Eine Reservierung vornehmen</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>

        <?php require_once('includes/footer.php'); ?>

    </body>

</html>