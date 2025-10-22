<?php
session_start();
include('includes/config.php'); // Assuming this configures your DB connection
error_reporting(0); // For development, you might want to show errors

// Database connection logic (assuming $dbh is available from config.php)
// In a real music app, your DB queries would target tables for songs, artists, genres, etc.
// Example:
// $sql = "SELECT tblsongs.*, tblartists.ArtistName, tblgenres.GenreName FROM tblsongs JOIN tblartists ON tblartists.id = tblsongs.ArtistID JOIN tblgenres ON tblgenres.id = tblsongs.GenreID";
// ... and so on for other queries.

// Placeholder data for demonstration, replace with actual DB fetches
function getMusicListings($dbh) {
    // This would be your actual DB query to get songs
    // For now, returning dummy data
    return [
        (object)['id' => 1, 'SongTitle' => 'Rhythmic Pulse', 'ArtistName' => 'Synthwave Collective', 'GenreName' => 'Electronic', 'ReleaseYear' => 2023, 'Duration' => '3:45', 'CoverImage' => 'assets/img/music_covers/cover1.jpg'],
        (object)['id' => 2, 'SongTitle' => 'Urban Echoes', 'ArtistName' => 'City Beats', 'GenreName' => 'Hip-Hop', 'ReleaseYear' => 2022, 'Duration' => '4:10', 'CoverImage' => 'assets/img/music_covers/cover2.jpg'],
        (object)['id' => 3, 'SongTitle' => 'Forest Whispers', 'ArtistName' => 'Acoustic Soul', 'GenreName' => 'Folk', 'ReleaseYear' => 2024, 'Duration' => '3:00', 'CoverImage' => 'assets/img/music_covers/cover3.jpg'],
        (object)['id' => 4, 'SongTitle' => 'Cosmic Journey', 'ArtistName' => 'Stardust Sounds', 'GenreName' => 'Ambient', 'ReleaseYear' => 2021, 'Duration' => '5:20', 'CoverImage' => 'assets/img/music_covers/cover4.jpg'],
    ];
}

function getBrands($dbh) {
    // This would be your actual DB query to get artists
    // For now, returning dummy data
    return [
        (object)['id' => 1, 'BrandName' => 'Synthwave Collective'],
        (object)['id' => 2, 'BrandName' => 'City Beats'],
        (object)['id' => 3, 'BrandName' => 'Acoustic Soul'],
        (object)['id' => 4, 'BrandName' => 'Stardust Sounds'],
    ];
}

function getRecentlyAdded($dbh) {
     // This would be your actual DB query to get recently added songs
     // For now, returning dummy data
    return [
        (object)['id' => 5, 'SongTitle' => 'Ocean Dreams', 'ArtistName' => 'Wave Riders', 'CoverImage' => 'assets/img/music_covers/cover5.jpg', 'Duration' => '3:55'],
        (object)['id' => 6, 'SongTitle' => 'Mountain Echoes', 'ArtistName' => 'Echoing Peaks', 'CoverImage' => 'assets/img/music_covers/cover6.jpg', 'Duration' => '4:05'],
    ];
}

$musicListings = getMusicListings($dbh);
$brands = getBrands($dbh); // Re-purposed for artists
$recentlyAdded = getRecentlyAdded($dbh); // Re-purposed for recently added music

$cnt = count($musicListings); // Count for total listings
?>

<!DOCTYPE HTML>
<html lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta name="keywords" content="music, songs, artists, genres, streaming">
<meta name="description" content="Discover and listen to your favorite music.">
<title>Harmony Stream | Music Listing</title>
<link rel="stylesheet" href="assets/css/bootstrap.min.css" type="text/css">
<link rel="stylesheet" href="assets/css/style.css" type="text/css">
<link rel="stylesheet" href="assets/css/owl.carousel.css" type="text/css">
<link rel="stylesheet" href="assets/css/owl.transitions.css" type="text/css">
<link href="assets/css/slick.css" rel="stylesheet">
<link href="assets/css/bootstrap-slider.min.css" rel="stylesheet">
<link href="assets/css/font-awesome.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&display=swap" rel="stylesheet">

<style>
/* General Body and Page Structure */
body {
    font-family: 'Montserrat', sans-serif;
    background-color: #121212; /* Dark background, Spotify-like */
    color: #b3b3b3; /* Light gray text for contrast */
    line-height: 1.6;
}

.container {
    max-width: 1200px;
}

/* Page Header */
.page-header {
    background-color: #000; /* Even darker header */
    padding: 80px 0;
    text-align: center;
    position: relative;
    overflow: hidden; /* For potential background effects */
}
.page-header_wrap {
    z-index: 2; /* Ensure content is above overlay */
    position: relative;
}
.page-heading h1 {
    color: #fff;
    font-size: 2.8em;
    font-weight: 700;
    margin-bottom: 10px;
}
.coustom-breadcrumb {
    padding: 0;
    margin: 0;
    list-style: none;
    display: flex;
    justify-content: center;
    color: #b3b3b3;
}
.coustom-breadcrumb li {
    margin: 0 5px;
    font-size: 0.9em;
}
.coustom-breadcrumb li a {
    color: #1DB954; /* Spotify green for links */
    text-decoration: none;
}
.coustom-breadcrumb li:last-child {
    color: #b3b3b3;
}
.dark-overlay {
    background: rgba(0, 0, 0, 0.6); /* Slightly darker overlay */
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    z-index: 1;
}

/* Listing Page Section */
.listing-page {
    padding: 60px 0;
    background-color: #121212;
}

/* Result Sorting Wrapper (can be used for filters/views) */
.result-sorting-wrapper {
    background-color: #181818;
    padding: 15px 20px;
    margin-bottom: 30px;
    border-radius: 8px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}
.sorting-count p {
    color: #fff;
    font-size: 1.1em;
    margin: 0;
}
.sorting-count span {
    font-weight: 700;
    color: #1DB954; /* Highlight count with green */
}

/* Product Listing Item (Music Card) */
.product-listing-m {
    background-color: #181818;
    border-radius: 8px;
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.4);
    margin-bottom: 30px;
    display: flex;
    flex-direction: row; /* Horizontal layout for desktop */
    align-items: center;
    overflow: hidden;
    transition: transform 0.2s ease-in-out, box-shadow 0.2s ease-in-out;
}
.product-listing-m:hover {
    transform: translateY(-5px);
    box-shadow: 0 6px 20px rgba(0, 0, 0, 0.6);
}

.product-listing-img {
    flex-shrink: 0;
    width: 200px; /* Fixed width for album cover */
    height: 200px; /* Fixed height */
    overflow: hidden;
    border-radius: 8px; /* Match card border radius */
}
.product-listing-img img {
    width: 100%;
    height: 100%;
    object-fit: cover; /* Ensure image covers the area */
    display: block;
}

.product-listing-content {
    padding: 20px 25px;
    flex-grow: 1;
}
.product-listing-content h5 {
    font-size: 1.6em;
    font-weight: 700;
    margin-top: 0;
    margin-bottom: 10px;
}
.product-listing-content h5 a {
    color: #fff;
    text-decoration: none;
    transition: color 0.3s ease;
}
.product-listing-content h5 a:hover {
    color: #1DB954; /* Green on hover */
}

.list-price { /* Could be 'Duration' or 'Listen Count' */
    font-size: 1.2em;
    font-weight: 600;
    color: #1DB954; /* Spotify green */
    margin-bottom: 15px;
}

.product-listing-content ul {
    list-style: none;
    padding: 0;
    margin: 0 0 20px 0;
    display: flex; /* Arrange specs horizontally */
    flex-wrap: wrap; /* Allow wrapping on smaller screens */
    gap: 15px; /* Space between items */
}
.product-listing-content ul li {
    font-size: 0.9em;
    color: #b3b3b3;
    display: flex;
    align-items: center;
}
.product-listing-content ul li i {
    color: #b3b3b3; /* Icon color */
    margin-right: 8px;
    font-size: 1.1em;
}

.btn {
    background-color: #1DB954;
    color: #fff;
    border: none;
    padding: 10px 25px;
    border-radius: 500px; /* Pill-shaped button */
    font-weight: 600;
    text-transform: uppercase;
    text-decoration: none;
    transition: background-color 0.3s ease;
}
.btn:hover {
    background-color: #1ed760;
    color: #fff;
}
.btn .angle_arrow {
    margin-left: 10px;
}

/* Side-Bar */
.sidebar_widget {
    background-color: #181818;
    padding: 25px;
    border-radius: 8px;
    margin-bottom: 30px;
}
.widget_heading h5 {
    color: #fff;
    font-size: 1.3em;
    font-weight: 700;
    margin-top: 0;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
}
.widget_heading h5 i {
    color: #b3b3b3;
    margin-right: 10px;
    font-size: 1.2em;
}

.sidebar_filter .form-group select {
    background-color: #282828;
    border: 1px solid #333;
    color: #fff;
    padding: 10px 15px;
    border-radius: 4px;
    width: 100%;
    margin-bottom: 15px;
    -webkit-appearance: none; /* Remove default arrow */
    -moz-appearance: none;
    appearance: none;
    background-image: url('data:image/svg+xml;charset=US-ASCII,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20width%3D%22292.4%22%20height%3D%22292.4%22%3E%3Cpath%20fill%3D%22%23b3b3b3%22%20d%3D%22M287%2069.4a17.6%2017.6%200%200%200-13-5.4H18.4c-6.5%200-12.3%203.2-16.1%208.1s-3.9%2011.6-1.5%2017.4l128.4%20140.2c4.3%204.7%2010.2%207.2%2016.1%207.2s11.8-2.5%2016.1-7.2l128.4-140.2c2.4-5.8%202.3-12.9-.1-17.4z%22%2F%3E%3C%2Fsvg%3E');
    background-repeat: no-repeat;
    background-position: right 10px center;
    background-size: 12px;
}
.sidebar_filter .form-group select option {
    background-color: #282828;
    color: #fff;
}

.sidebar_filter .btn-block {
    width: 100%;
}

/* Recently Added Cars (Music) */
.recent_addedcars ul {
    list-style: none;
    padding: 0;
    margin: 0;
}
.recent_addedcars ul li {
    background-color: #282828; /* Slightly lighter background for recent items */
    padding: 15px;
    margin-bottom: 15px;
    border-radius: 8px;
    display: flex;
    align-items: center;
}
.recent_post_img {
    flex-shrink: 0;
    width: 60px;
    height: 60px;
    overflow: hidden;
    border-radius: 4px;
    margin-right: 15px;
}
.recent_post_img img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.recent_post_title a {
    color: #fff;
    text-decoration: none;
    font-size: 1em;
    font-weight: 600;
    display: block;
    margin-bottom: 5px;
    transition: color 0.3s ease;
}
.recent_post_title a:hover {
    color: #1DB954;
}
.widget_price { /* Re-purposed for song duration */
    color: #b3b3b3;
    font-size: 0.9em;
}

/* Footer */
.site-footer {
    background-color: #000;
    color: #b3b3b3;
    padding: 60px 0 30px;
    border-top: 1px solid #282828;
}
/* Styles for footer are copied from your previous Spotify-like example */
.footer-heading {
    color: #fff;
    font-size: 1.2rem;
    font-weight: 700;
    margin-bottom: 20px;
}

.footer-info p, .footer-links ul li a, .copyright {
    color: #b3b3b3;
    line-height: 1.6;
}

.social-links {
    display: flex;
    gap: 15px;
    margin-top: 20px;
}

.social-links a {
    color: #b3b3b3;
    font-size: 20px;
    transition: color 0.3s ease;
}

.social-links a:hover {
    color: #1DB954;
}

.footer-links ul li a {
    text-decoration: none;
    transition: color 0.3s ease;
}

.footer-links ul li a:hover {
    color: #1DB954;
}

.footer-bottom {
    margin-top: 40px;
    padding-top: 20px;
    border-top: 1px solid #282828;
    text-align: center;
}

.copyright {
    font-size: 0.9rem;
}

/* Responsive adjustments */
@media (max-width: 767px) {
    .product-listing-m {
        flex-direction: column; /* Stack image and content on small screens */
        text-align: center;
    }
    .product-listing-img {
        width: 100%;
        height: auto; /* Allow height to adjust */
        padding-bottom: 10px; /* Space below image */
        border-radius: 8px 8px 0 0;
    }
    .product-listing-content ul {
        justify-content: center; /* Center specs */
    }
    .col-md-9, .col-md-3 {
        padding: 0 15px; /* Add padding for columns on small screens */
    }
    .col-md-push-3, .col-md-pull-9 {
        float: none; /* Disable push/pull for stacking */
        width: 100%;
    }
    .sidebar_widget {
        margin-top: 30px; /* Space out sidebar on small screens */
    }
}
</style>

</head>
<body>

<?php include('includes/colorswitcher.php');?>
<?php include('includes/header.php');?> <section class="page-header listing_page">
  <div class="container">
    <div class="page-header_wrap">
      <div class="page-heading">
        <h1>Music Listing</h1>
      </div>
      <ul class="coustom-breadcrumb">
        <li><a href="#">Home</a></li>
        <li>Music Listing</li>
      </ul>
    </div>
  </div>
  <div class="dark-overlay"></div>
</section>
<section class="listing-page">
  <div class="container">
    <div class="row">
      <div class="col-md-9 col-md-push-3">
        <div class="result-sorting-wrapper">
          <div class="sorting-count">
            <p><span><?php echo htmlentities($cnt);?> Listings</span></p>
          </div>
        </div>

        <?php 
        if(!empty($musicListings)) { // Check if there's data
            foreach($musicListings as $song) { ?>
                <div class="product-listing-m">
                  <div class="product-listing-img">
                    <img src="<?php echo htmlentities($song->CoverImage);?>" class="img-responsive" alt="Album Cover" />
                  </div>
                  <div class="product-listing-content">
                    <h5><a href="song-details.php?songid=<?php echo htmlentities($song->id);?>"><?php echo htmlentities($song->SongTitle);?> - <?php echo htmlentities($song->ArtistName);?></a></h5>
                    <p class="list-price"><i class="fa fa-clock-o" aria-hidden="true"></i> <?php echo htmlentities($song->Duration);?></p>
                    <ul>
                      <li><i class="fa fa-user" aria-hidden="true"></i> <?php echo htmlentities($song->ArtistName);?></li>
                      <li><i class="fa fa-tag" aria-hidden="true"></i> <?php echo htmlentities($song->GenreName);?></li>
                      <li><i class="fa fa-calendar" aria-hidden="true"></i> <?php echo htmlentities($song->ReleaseYear);?></li>
                    </ul>
                    <a href="song-details.php?songid=<?php echo htmlentities($song->id);?>" class="btn"><i class="fa fa-play" aria-hidden="true"></i> Listen Now <span class="angle_arrow"><i class="fa fa-angle-right" aria-hidden="true"></i></span></a>
                  </div>
                </div>
            <?php } 
        } else { ?>
            <p style="color: #b3b3b3; text-align: center; padding: 50px;">No music listings found.</p>
        <?php } ?>
      </div>

      <aside class="col-md-3 col-md-pull-9">
        <div class="sidebar_widget">
          <div class="widget_heading">
            <h5><i class="fa fa-search" aria-hidden="true"></i> Find Your Music </h5>
          </div>
          <div class="sidebar_filter">
            <form action="search-musicresult.php" method="post">
              <div class="form-group select">
                <select class="form-control" name="artist">
                  <option>Select Artist</option>
                  <?php 
                  if(!empty($brands)) { // Re-purposed for artists
                      foreach($brands as $artist) { ?>  
                          <option value="<?php echo htmlentities($artist->id);?>"><?php echo htmlentities($artist->BrandName);?></option>
                      <?php }
                  } ?>
                </select>
              </div>
              <div class="form-group select">
                <select class="form-control" name="genre">
                  <option>Select Genre</option>
                  <option value="Pop">Pop</option>
                  <option value="Rock">Rock</option>
                  <option value="Electronic">Electronic</option>
                  <option value="Hip-Hop">Hip-Hop</option>
                  <option value="Folk">Folk</option>
                </select>
              </div>
              <div class="form-group">
                <button type="submit" class="btn btn-block"><i class="fa fa-search" aria-hidden="true"></i> Search Music</button>
              </div>
            </form>
          </div>
        </div>

        <div class="sidebar_widget">
          <div class="widget_heading">
            <h5><i class="fa fa-headphones" aria-hidden="true"></i> Recently Added Music</h5>
          </div>
          <div class="recent_addedcars">
            <ul>
            <?php 
            if(!empty($recentlyAdded)) {
                foreach($recentlyAdded as $recentSong) { ?>
                    <li class="gray-bg">
                        <div class="recent_post_img"> 
                            <a href="song-details.php?songid=<?php echo htmlentities($recentSong->id);?>">
                                <img src="<?php echo htmlentities($recentSong->CoverImage);?>" alt="Album Cover">
                            </a> 
                        </div>
                        <div class="recent_post_title"> 
                            <a href="song-details.php?songid=<?php echo htmlentities($recentSong->id);?>"><?php echo htmlentities($recentSong->SongTitle);?></a>
                            <p class="widget_price"><i class="fa fa-clock-o" aria-hidden="true"></i> <?php echo htmlentities($recentSong->Duration);?></p>
                        </div>
                    </li>
                <?php }
            } else { ?>
                <li><p style="color: #b3b3b3;">No recently added music.</p></li>
            <?php } ?>
            </ul>
          </div>
        </div>
      </aside>
      </div>
  </div>
</section>
<?php include('includes/footer.php');?> <div id="back-top" class="back-top"> <a href="#top"><i class="fa fa-angle-up" aria-hidden="true"></i> </a> </div>
<?php include('includes/login.php');?> <?php include('includes/registration.php');?> <?php include('includes/forgotpassword.php');?> <script src="assets/js/jquery.min.js"></script>
<script src="assets/js/bootstrap.min.js"></script> 
<script src="assets/js/interface.js"></script> 
<script src="assets/switcher/js/switcher.js"></script>
<script src="assets/js/bootstrap-slider.min.js"></script> 
<script src="assets/js/slick.min.js"></script> 
<script src="assets/js/owl.carousel.min.js"></script>

</body>
</html>