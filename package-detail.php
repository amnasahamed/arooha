<?php
require_once 'backend/config/config.php';
require_once 'backend/includes/db.php';

// Get package slug from URL
$slug = $_GET['slug'] ?? '';
if (empty($slug)) {
    header('Location: tourlist.html');
    exit;
}

// Fetch package details
$dbConfig = require BASE_PATH . '/config/database.php';
$prefix = $dbConfig['prefix'];

$package = db()->fetchOne("SELECT * FROM {$prefix}packages WHERE slug = ? AND status = 'active'", [$slug]);

if (!$package) {
    header('Location: tourlist.html');
    exit;
}

// Fetch related data
$days = db()->fetchAll("SELECT * FROM {$prefix}package_days WHERE package_id = ? ORDER BY day_number ASC", [$package['id']]);
$pricings = db()->fetchAll("SELECT * FROM {$prefix}package_pricing WHERE package_id = ? ORDER BY departure_date ASC", [$package['id']]);
$highlights = db()->fetchAll("SELECT * FROM {$prefix}package_highlight_images WHERE package_id = ? ORDER BY id ASC", [$package['id']]);

// Format inclusions and exclusions
$inclusions = array_filter(explode("\n", $package['tour_inclusions']));
$exclusions = array_filter(explode("\n", $package['tour_exclusions']));
?>
<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml" lang="zxx">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title><?php echo htmlspecialchars($package['name']); ?> - Arooha Leisure</title>
    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="images/Arooha- Favicon.png">
    <!-- Bootstrap core CSS -->
    <link href="css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <!--Default CSS-->
    <link href="css/default.css" rel="stylesheet" type="text/css">
    <!--Custom CSS-->
    <link href="css/style.css" rel="stylesheet" type="text/css">
    <!--Color Switcher CSS-->
    <link rel="stylesheet" href="css/color/color-default.css">
    <!--Plugin CSS-->
    <link href="css/plugin.css" rel="stylesheet" type="text/css">
    <!--Flaticons CSS-->
    <link href="fonts/flaticon.css" rel="stylesheet" type="text/css">
    <!--Font Awesome-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.11.2/css/all.min.css">
</head>
<body>

   <!-- Preloader -->
   <div id="preloader"></div>
<!-- Preloader Ends -->

<!-- header starts -->
<header class="main_header_area">
    <div class="header-content">
        <div class="container">
            <div class="links links-left">
                <ul>
                    <li><a href="whatsapp://send?text=Hi, Can i get more details?&phone=+971 50 8381922"
                        target="_blank"><i class="fab fa-whatsapp"></i> +971 50 8381922</a></li>
                    <li><a href="mailto:mail@travelshop.ae"><i class="fa fa-envelope-open"></i> mail@travelshop.ae</a></li>
                </ul>
            </div>
            <div class="links links-right pull-right">
                <ul>
                    <li>
                        <ul class="social-links">
                            <li><a href="https://www.facebook.com/share/5JcofumzaZpkTWxj/?mibextid=qi2Omg" target="_blank"><i class="fab fa-facebook" aria-hidden="true"></i></a></li>
                            <li><a href="https://www.instagram.com/travelshop.ae?utm_source=qr&igsh=eG40dzUxcm9xdXJs" target="_blank"><i class="fab fa-instagram" aria-hidden="true"></i></a></li>
                            <li><a href="https://www.linkedin.com/company/travelshopuaeind1/" target="_blank"><i class="fab fa-linkedin" aria-hidden="true"></i></a></li>
                        </ul>
                    </li>

                        <div class="header_sidemenu">
                            <div class="menu">
                                <div class="close-menu">
                                    <i class="fa fa-times white"></i>
                                </div>
                                 <div class="m-contentmain">
                                    <div class="m-logo mar-bottom-30">
                                        <img src="images/Arooha Logo.png" alt="m-logo" width="200">
                                    </div>

                                    <div class="content-box mar-bottom-30">
                                        <h3 class="white">Get In Touch</h3>
                                        <p class="white">Our dedicated team is ready to assist you with personalized travel solutions, ensuring your journey is smooth and memorable. Get in touch today!</p>
                                        <a href="contact.html" class="biz-btn biz-btn1">Contact Us</a>
                                    </div>

                                    <div class="contact-info">
                                        <h4 class="white">Contact Info</h4>
                                        <ul>
                                            <li><i class="fa fa-map-marker-alt"></i>Office 722 Block B Business Village Port Saeed
                                                Deira - Dubai</li>
                                            <li><i class="fa fa-phone-alt"></i>+971 4 8769403</li>
                                            <li><i class="fa fa-envelope-open"></i>mail@travelshop.ae</li>
                                            <li><i class="fa fa-clock"></i> Week Days: 09.00 to 18.00 Sunday: Closed</li>
                                        </ul>
                                </div>
                                </div>
                            </div>

                            <div class="mhead">
                                <span class="menu-ham"><i class="fa fa-bars white"></i></span>
                            </div>
                        </div>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- Navigation Bar -->
    <div class="header_menu affix-top">
        <nav class="navbar navbar-default">
            <div class="container">
                <div class="navbar-flex">
                    <!-- Brand and toggle get grouped for better mobile display -->
                    <div class="navbar-header">
                        <a class="navbar-brand" href="index.html">
                            <img src="images/Arooha Logo.png" alt="image" width="150">
                        </a>
                    </div>
                    <!-- Collect the nav links, forms, and other content for toggling -->
                    <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">
                        <ul class="nav navbar-nav" id="responsive-menu">
                            <li><a href="index.html">Home</a></li>
                            <li><a href="about.html">About Us</a></li>
                            <li><a href="service.html">Services</a></li>
                            <li><a href="tourlist.html">Packages</a></li>
                            <li><a href="blog-full.html">Blog</a></li>
                            <li><a href="gallery.html">Gallery</a></li>
                            <li><a href="contact.html">Contact Us</a></li>
                            <li class="dropdown submenu"><a href="#search1" class="mt_search"><i class="fa fa-search"></i></a></li>
                        </ul>
                    </div><!-- /.navbar-collapse -->
                    <div id="slicknav-mobile"></div>
                </div>
            </div><!-- /.container-fluid -->
        </nav>
    </div>

    <!-- Navigation Bar Ends -->
</header>
<!-- header ends -->

    <!-- Breadcrumb -->
    <section class="breadcrumb-outer text-center">
        <div class="container">
            <div class="breadcrumb-content">
                <h2 class="white"><?php echo htmlspecialchars($package['breadcrumb_title'] ?: $package['location']); ?></h2>
                <nav aria-label="breadcrumb">
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?php echo htmlspecialchars($package['name']); ?></li>
                    </ul>
                </nav>
            </div>
        </div>
        <div class="overlay"></div>
    </section>
    <!-- BreadCrumb Ends -->

    <!-- tour detail starts -->
    <section class="single">
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-xs-12">
                    <div class="single-content">
                        <div class="single-full-title section-border">
                            <div class="single-title">
                                <h2><?php echo htmlspecialchars($package['heading'] ?: $package['name']); ?></h2>
                                <p><i class="flaticon-location-pin"></i> <?php echo htmlspecialchars($package['location']); ?></p>

                            </div>
                        </div>
                        <div class="tour-includes">
                            <ul>
                                <li><i class="fa fa-clock-o" aria-hidden="true"></i>Duration : <?php echo $package['days']; ?> Days</li>
                                <?php if ($package['start_date'] && $package['end_date']): ?>
                                <li><i class="fa fa-calendar" aria-hidden="true"></i>Date : <?php echo date('M d', strtotime($package['start_date'])); ?> - <?php echo date('M d', strtotime($package['end_date'])); ?></li>
                                <?php endif; ?>
                                <li><i class="fa fa-map-signs" aria-hidden="true"></i> Pickup & Drop : <?php echo htmlspecialchars($package['pickup_option']); ?></li>
                            </ul>
                        </div>
                        <div class="description mar-bottom-30">

                            <?php if (!empty($days)): ?>
                            <div class="itinerary mar-bottom-30">
                                <h3>Itinerary</h3>
                                <?php foreach ($days as $index => $day): ?>
                                <div class="itinerary-item">
                                    <button type="button" class="btn btn-info" data-toggle="collapse" data-target="#it<?php echo $day['id']; ?>"><i class="fa fa-angle-double-right" aria-hidden="true"></i></button>
                                    <p class="mar-bottom-0"><span>Day <?php echo $day['day_number']; ?></span> - <?php echo htmlspecialchars($day['title']); ?></p>
                                    <div id="it<?php echo $day['id']; ?>" class="collapse <?php echo $index == 0 ? 'in' : ''; ?> itinerary-para">
                                        <?php echo nl2br(htmlspecialchars($day['description'])); ?>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>

                            <?php if (!empty($inclusions) || !empty($exclusions)): ?>
                            <div class="col-md-6 mar-top-40 mar-bottom-40">
                               <h4>Inclusions</h4>
                                <ul>
                                    <?php foreach ($inclusions as $item): ?>
                                    <li><i class="fa fa-check"></i> <?php echo htmlspecialchars(trim($item)); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <div class="col-md-6 mar-top-40 mar-bottom-40">
                               <h4>Exclusions</h4>
                                <ul>
                                    <?php foreach ($exclusions as $item): ?>
                                    <li><i class="fa fa-close"></i> <?php echo htmlspecialchars(trim($item)); ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                            <?php endif; ?>

                        </div>

                        <?php if (!empty($pricings)): ?>
                        <table>
                            <thead>
                              <tr>
                                <th>Departure Date</th>
                                <th>Adult</th>
                                <th>Single</th>
                                <th>Child <br> (6–11 yrs)</th>
                                <th>Child (2–5 yrs)</th>
                                <th>Infant</th>
                                <th>Book</th>
                              </tr>
                            </thead>
                            <tbody>
                              <?php foreach ($pricings as $pricing): ?>
                              <tr>
                                <td data-label="Departure Date"><?php echo date('d M Y', strtotime($pricing['departure_date'])); ?></td>
                                <td data-label="Adult">AED <?php echo number_format($pricing['adult_price'], 0); ?></td>
                                <td data-label="Single">AED <?php echo number_format($pricing['single_price'], 0); ?></td>
                                <td data-label="Child (6–11 yrs)">AED <?php echo number_format($pricing['child_6_11_price'], 0); ?></td>
                                <td data-label="Child (2–5 yrs)">AED <?php echo number_format($pricing['child_2_5_price'], 0); ?></td>
                                <td data-label="Infant">AED <?php echo number_format($pricing['infant_price'], 0); ?></td>
                                <td data-label="Book">
                                  <a href="contact.html"><button class="book-now">Book Now</button></a>
                                </td>
                              </tr>
                              <?php endforeach; ?>
                            </tbody>
                          </table>
                          <?php endif; ?>

                          <?php if (!empty($package['terms_conditions'])): ?>
                          <div class="col-md-12 mar-top-40 mar-bottom-40 description">
                            <h3>Terms and Conditions</h3>
                            <?php echo nl2br(htmlspecialchars($package['terms_conditions'])); ?>
                        </div>
                        <?php endif; ?>

                    </div>
                </div>

                <div class="col-md-4 col-xs-12">
                    <div class="list-sidebar">


                        <div class="sidebar-item">
                            <div class="sidebar-contact text-center">
                                <i class=" fa fa-phone-alt"></i>
                                <h3><span>Book</span> by phone</h3>
                                <a href="tel:+971 58 895 7862" class="phone">+971 58 895 7862</a>
                                <small>Monday to Saturday 9.00am - 18:00pm</small>
                                <a href="whatsapp://send?text=Hi, Can i get more details?&phone=+971588957862" class="biz-btn mar-top-40">For more details</a>
                            </div>
                        </div>

                        <?php if (!empty($highlights)): ?>
                        <h3>Highlights</h3>
                        <?php foreach ($highlights as $highlight): ?>
                        <div class="sidebar-item">
                           <img src="<?php echo $highlight['image_url']; ?>" alt="<?php echo htmlspecialchars($highlight['caption']); ?>">
                           <?php if (!empty($highlight['caption'])): ?>
                           <p style="padding: 10px; background: #f5f5f5; margin-top: -4px;"><?php echo htmlspecialchars($highlight['caption']); ?></p>
                           <?php endif; ?>
                        </div>
                        <?php endforeach; ?>
                        <?php endif; ?>


                        <?php if (!empty($package['map_location'])): ?>
                        <div class="single-map mar-bottom-30">
                            <h3>Map</h3>
                            <div id="map" style="height: 600px; width:100%;">
                                <iframe src="<?php echo htmlspecialchars($package['map_location']); ?>"
                                        width="100%" height="600" style="border:0;" allowfullscreen=""
                                        loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>

        </div>
    </section>
    <!-- tour detail ends -->



 <!-- footer starts -->
 <footer>
    <div class="footer-upper pad-bottom-50">
        <div class="container">
            <div class="row">
                <div class="col-md-4 col-sm-12 col-xs-12">
                    <div class="footer-about">
                        <div class="footer-about-in mar-bottom-30">
                            <h3 class="white">Need Help?</h3>
                            <div class="footer-phone">
                                <div class="cont-icon"><i class="flaticon-call"></i></div>
                                <div class="cont-content mar-left-20">
                                    <p class="mar-0">Got Questions? Call us 24/7!</p>
                                    <p class="bold mar-0"><span>Call Us:</span> +971 4 8769403</p>
                                </div>
                            </div>
                        </div>
                        <h3 class="white">Contact Info</h3>
                        <p>Location: Office 722 Block B Business Village Port Saeed
                            Deira - Dubai</p>
                        <ul class="social-links">
                           <li><a href="https://www.facebook.com/share/5JcofumzaZpkTWxj/?mibextid=qi2Omg" target="_blank"><i class="fab fa-facebook" aria-hidden="true"></i></a></li>
                        <li><a href="https://www.instagram.com/travelshop.ae?utm_source=qr&igsh=eG40dzUxcm9xdXJs" target="_blank"><i class="fab fa-instagram" aria-hidden="true"></i></a></li>
                        <li><a href="https://www.linkedin.com/company/travelshopuaeind1/" target="_blank"><i class="fab fa-linkedin" aria-hidden="true"></i></a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-2 col-sm-6 col-xs-12">
                    <div class="footer-links">
                        <h3 class="white">Company</h3>
                        <ul>
                            <li><a href="about.html">About Us</a></li>
                            <li><a href="service.html">Services</a></li>
                            <li><a href="tourlist.html">Packages</a></li>
                            <li><a href="blog-full.html">Blog</a></li>
                            <li><a href="gallery.html">Gallery</a></li>
                            <li><a href="contact.html">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-2 col-sm-6 col-xs-12">
                    <div class="footer-links">
                        <h3 class="white">Locations</h3>
                        <ul>
                            <li><a href="https://www.google.com/maps/search/First+Floor,Adakandy+Complex,Above+U+S+Polo+Showroom,Mavoor+Road,+Kozhikode+-+673004/@11.256221,75.7921276,17z?entry=ttu" target="_blank">Kozhikode</a></li>
                            <li><a href="#">Trivandrum</a></li>
                            <li><a href="#">Cochin</a></li>
                            <li><a href="#">Delhi</a></li>
                            <li><a href="https://www.google.com/maps/place/Business+Village+Tower+B/@25.2569478,55.3239458,17z/data=!3m1!4b1!4m6!3m5!1s0x3e5f5d6dfef6eb21:0x95b06789864be5e7!8m2!3d25.2569478!4d55.3265207!16s%2Fg%2F11vlr072c8?entry=ttu">Dubai</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4 col-sm-12 col-xs-12">
                    <div class="footer-subscribe">
                        <h3 class="white">Subscribe Now</h3>
                        <p class="white">Sign up for our mailing list to get latest updates and offers</p>
                        <form>
                            <input type="email" placeholder="Your Email">
                            <a href="#" class="biz-btn mar-top-15">Subscribe</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="footer-copyright">
        <div class="container">
            <div class="copyright-text text-center">
                <p class="mar-0">2024 Travelshop. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>
<!-- footer ends -->

    <!-- Back to top start -->
    <div id="back-to-top">
        <a href="#"></a>
    </div>
    <!-- Back to top ends -->

    <!-- search popup -->
    <div id="search1">
        <button type="button" class="close">×</button>
        <form>
            <input type="search" value="" placeholder="type keyword(s) here" />
            <button type="submit" class="btn btn-primary">Search</button>
        </form>
    </div>


   <!-- whatsapp -->
  <div class="whats-float">
    <a href="whatsapp://send?text=Hi, Can i get more details?&phone=+971508381922"
    target="_blank">
        <i class="fab fa-whatsapp"></i><span>WhatsApp<br><small>+971 50 838 19 22 </small></span>
    </a>
</div>


    <!-- *Scripts* -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/plugin.js"></script>
    <script src="js/main.js"></script>
    <script src="js/menu.js"></script>
    <script src="js/custom-nav.js"></script>

</body>
</html>
