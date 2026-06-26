<!DOCTYPE html>
<html lang="en">

<head>
<style>
        /* Center the table on the page */
        #guideTable {
            margin-top:5%;
            margin-left: auto;
            margin-right: auto;
            width: 80%; /* Optional: Adjust the width as needed */
        }

        /* Center content inside the table cells */
        #guideTable td, #guideTable th {
            text-align: center;
            padding: 8px;
        }

        /* Change the table's background color and border style */
        #guideTable {
            border-collapse: collapse; /* Make sure the borders are joined together */
            background-color: #f4f4f4; /* Change the background color of the table */
        }

        /* Style the table headers */
        #guideTable th {
            background-color: #e75b1e; /* Green header background */
            color: white; /* White text for the header */
        }

        /* Style the rows */
        #guideTable tr:nth-child(even) {
            background-color: #f2f2f2; /* Light gray for even rows */
        }

        #guideTable tr:hover {
            background-color: #ddd; /* Light hover effect on rows */
        }

        /* Add borders to the table */
        #guideTable, #guideTable th, #guideTable td {
            border: 1px solid #ddd;
        }
    </style>

    <!-- Basic -->
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">

    <!-- Mobile Metas -->
    <meta name="viewport" content="width=device-width, maximum-scale=1, initial-scale=1, user-scalable=0">

    <!-- Site Metas -->
    <title>tuni-flavor _Project web </title>
    <meta name="keywords" content="TUNI-FLAVOR est une plateforme en ligne pour découvrir la cuisine tunisienne. Elle propose des recettes traditionnelles, des vidéos de chefs professionnels, et des recommandations de restaurants. Pour un tarif abordable, les utilisateurs peuvent apprendre à cuisiner des plats authentiques grâce à des tutoriels vidéo, tout en explorant le patrimoine culinaire de la Tunisie.">
    <meta name="description" content="">
    <meta name="author" content="">

    <!-- Site Icons -->
    <link rel="shortcut icon" href="images/favicon.ico" type="image/x-icon" />
    <link rel="apple-touch-icon" href="images/apple-touch-icon.png">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Site CSS -->
    <link rel="stylesheet" href="css/style.css">
    <!-- Responsive CSS -->
    <link rel="stylesheet" href="css/responsive.css">
    <!-- color -->
    <link id="changeable-colors" rel="stylesheet" href="css/colors/orange.css" />

    <!-- Modernizer -->
    <script src="js/modernizer.js"></script>

    <!--[if lt IE 9]>
      <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
      <script src="https://oss.maxcdn.com/libs/respond.js/1.4.2/respond.min.js"></script>
    <![endif]-->

</head>

<body>
    <div id="loader">
        <div id="status"></div>
    </div>
    <div id="site-header">
        <header id="header" class="header-block-top">
            <div class="container">
                <div class="row">
                    <div class="main-menu">
                        <!-- navbar -->
                        <nav class="navbar navbar-default" id="mainNav">
                            <div class="navbar-header">
                                <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#navbar" aria-expanded="false" aria-controls="navbar">
                                    <span class="sr-only">Toggle navigation</span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                    <span class="icon-bar"></span>
                                </button>
                                <div class="logo">
                                    <a class="navbar-brand js-scroll-trigger logo-header" href="#">
                                        <img src="images/logo.png" alt="">
                                    </a>
                                </div>
                            </div>
                            <div id="navbar" class="navbar-collapse collapse">
                                <ul class="nav navbar-nav navbar-right">
                                    <li class="active"><a href="#banner">Home</a></li>
                                    <li><a href="#about">About us</a></li>
                                    <li><a href="#guide">Guide</a></li>
                                    <li><a href="../Back Office/dash.html">dash</a></li>
                                    <li><a href="#footer">Contact us</a></li>
                                </ul>
                            </div>
                            <!-- end nav-collapse -->
                        </nav>
                        <!-- end navbar -->
                    </div>
                </div>
                <!-- end row -->
            </div>
            <!-- end container-fluid -->
        </header>
        <!-- end header -->
    </div>
	<!-- end site-header -->
	
    <div id="banner" class="banner full-screen-mode parallax">
        <div class="container pr">
            <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                <div class="banner-static">
                    <div class="banner-text">
                        <div class="banner-cell">
                            <h1>TUNI-FLAVOUR <span class="typer" id="some-id" data-delay="200" data-delim=":" data-words="Authentique:Gourmand:Inspirant" data-colors="red"></span><span class="cursor" data-cursorDisplay="_" data-owner="some-id"></span></h1>
                            <h2>Les secrets de la cuisine tunisienne dévoilés </h2>
                            <p>Une référence incontournable pour tous les amoureux de la cuisine tunisienne</p>
                           
                            <a href="#about">
                                <div class="mouse"></div>
                            </a>
                        </div>
                        <!-- end banner-cell -->
                    </div>
                    <!-- end banner-text -->
                </div>
                <!-- end banner-static -->
            </div>
            <!-- end col -->
        </div>
        <!-- end container -->
    </div>
    <!-- end banner -->
<!-- -------------------------------------------------------------------------------------------------------- -->
    <div id="about" class="about-main pad-top-100 pad-bottom-100">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                    <div class="wow fadeIn" data-wow-duration="1s" data-wow-delay="0.1s">
                        <h2 class="block-title"> About Us </h2>
                        <h3>TUNI-FLAVOUR : La cuisine tunisienne, un héritage à partager</h3>
                        <p> TUNI-FLAVOUR a été créé pour préserver et partager l'héritage culinaire de la Tunisie. Notre mission est de vous faire découvrir les saveurs authentiques de notre pays, à travers des recettes transmises de génération en génération. Rejoignez notre communauté et partagez vos propres créations culinaires ! </p>

                        
                    </div>
                </div>
                <!-- end col -->
                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                    <div class="wow fadeIn" data-wow-duration="1s" data-wow-delay="0.1s">
                        <div class="about-images">
                            <img class="about-main" src="images/about-main.jpg" alt="About Main Image">
                            <img class="about-inset" src="images/about-inset.jpg" alt="About Inset Image">
                        </div>
                    </div>
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container -->
    </div>
    <div class="bgI">
        <div id="guide" class="guide">
            <div class="cont">
                <h2 class="title">Notre Guide</h2><br>
                <p class="desc">Cette section est destinée à ceux qui recherchent des conseils ou souhaitent apprendre auprès de chefs tunisiens professionnels grâce à des tutoriels vidéo.</p>
                <div class="cont">
                    <div class="membre">
                        <img src="images/taysir.jpeg" alt="Teyssir Ksouri">
                        <h3>Teyssir Ksouri</h3>
                        <p>Teyssir Ksouri est un expert de la cuisine tunisienne, dédié à partager son savoir à travers des ateliers et des vidéos, inspirant ceux qui souhaitent maîtriser cette cuisine authentique.</p>
                    </div>
                    <div class="membre">
                        <img src="images/rafik.jpg" alt="Rafik Tlatli">
                        <h3>Rafik Tlatli</h3>
                        <p>Rafik Tlatli est un chef tunisien réputé pour sa maîtrise de la cuisine traditionnelle et ses apparitions télévisées. Il valorise le patrimoine culinaire en partageant ses recettes et son expertise avec créativité.</p>
                    </div>
                    <div class="membre">
                        <img src="images/wafik.jpeg" alt="Wafik Belaid">
                        <h3>Wafik Belaid</h3>
                        <p>Wafik Belaid est un chef tunisien connu pour moderniser la cuisine traditionnelle tout en préservant ses saveurs authentiques.</p>
                    </div>
                    
                </div>
            </div>
            
            <table id="guideTable" class="table table-bordered">
            <tr>
                <th>Titre</th>
                <th>Description</th>
                <th>URL</th>
                <th>Date Creation</th>
                <th>Catégorie</th>
            </tr>

            <?php
            include_once "../../Controller/guideC.php";


            $guideC=new GuideController();
            $list=$guideC->listGuideWithCategory();
            foreach ($list as $guide) {
                echo "<tr>
                        <td>" . $guide['titre'] . "</td>
                        <td>" . $guide['description'] . "</td>
                        <td><a href='" . $guide['url'] . "'>Voir le guide</a></td>
                        <td>" . $guide['date_creation'] . "</td>
                        <td>" . $guide['nomCategorie'] . "</td>
                      </tr>";
            }
            ?>
        </table>
    </div>
            
    
        
        </div>
        </div>

   
<!--------------------------------------------------------------------------------------------------------->

<!------------------------------------------------------------------------------------------------------------->

   
    


  
  
<!----------------------------------------------------------->
    
<!--------------------------------------------------------------------------------->
   

<!-------------------------------------- ------------------------------------->
    
<!--------------------------------------------------------------------------------->
  
        <div class="footer-box pad-top-70">
            <div class="container">
                <div class="row">
                    <div class="footer-in-main">
                        <div class="footer-logo">
                            <div class="text-center">
                                <img src="images/logo.png" alt="" />
                            </div>
                        </div>
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="footer-box-a">
                                <h3>About Us</h3>
                                <p>Aenean commodo ligula eget dolor aenean massa. Cum sociis nat penatibu set magnis dis parturient montes.</p>
                                <ul class="socials-box footer-socials pull-left">
                                    <li>
                                        <a href="#">
                                            <div class="social-circle-border"><i class="fa  fa-facebook"></i></div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <div class="social-circle-border"><i class="fa fa-twitter"></i></div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <div class="social-circle-border"><i class="fa fa-google-plus"></i></div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <div class="social-circle-border"><i class="fa fa-pinterest"></i></div>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#">
                                            <div class="social-circle-border"><i class="fa fa-linkedin"></i></div>
                                        </a>
                                    </li>
                                </ul>

                            </div>
                            <!-- end footer-box-a -->
                        </div>
                        <!-- end col -->
                       
                        
                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12">
                            <div class="footer-box-c">
                                <h3>Contact Us</h3>
                                <p>
                                    <i class="fa fa-map-signs" aria-hidden="true"></i>
                                    <span>6 E Esplanade, St Albans VIC 3021, Australia</span>
                                </p>
                                <p>
                                    <i class="fa fa-mobile" aria-hidden="true"></i>
                                    <span>
									+91 80005 89080 
								</span>
                                </p>
                                <p>
                                    <i class="fa fa-envelope" aria-hidden="true"></i>
                                    <span><a href="#">support@foodfunday.com</a></span>
                                </p>
                            </div>
                            <!-- end footer-box-c -->
                        </div>
                        <!-- end col -->
                       
                    </div>
                    <!-- end footer-in-main -->
                </div>
                <!-- end row -->
            </div>
           
           
        </div>
        <!-- end footer-box -->
    </div>
    <!-- end footer-main -->

    

    <a href="#" class="scrollup" style="display: none;">Scroll</a>

    <section id="color-panel" class="close-color-panel">
        <a class="panel-button gray2"><i class="fa fa-cog fa-spin fa-2x"></i></a>
        <!-- Colors -->
        <div class="segment">
            <h4 class="gray2 normal no-padding">Color Scheme</h4>
            <a title="orange" class="switcher orange-bg"></a>
            <a title="strong-blue" class="switcher strong-blue-bg"></a>
            <a title="moderate-green" class="switcher moderate-green-bg"></a>
            <a title="vivid-yellow" class="switcher vivid-yellow-bg"></a>
        </div>
    </section>
    

    <script src="js/script.js"></script>
    <!-- ALL JS FILES -->
    <script src="js/all.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <!-- ALL PLUGINS -->
    <script src="js/custom.js"></script>
</body>

</html>