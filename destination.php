<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "connect.php";

/* GET PLACE */
$place = strtolower($_GET['place'] ?? 'goa');

/* DATA */
$data = [

"goa" => [
"title"=>"Goa",
"tagline"=>"Sun, Sand & Beaches",
"image"=>"goa.jpeg",
"culture"=>"Goa has a mix of Indian & Portuguese culture with beaches and nightlife.",
"culture_img"=>"goa1.png",

"gems"=>[
["Butterfly Beach","South Goa","butterfly.jpg"],
["Divar Island","North Goa","divar.jpg"]
],

"flights"=>[
["Mumbai → Goa","6E 532",4200,"flights.jpg"],
["Delhi → Goa","AI 884",6800,"flights.jpg"]
],

"hotels"=>[
["Beach Resort","Calangute",3500,"hotels.jpg"],
["Sea View Hotel","Baga",5500,"hotels.jpg"]
],

"buses"=>[
["Pune → Goa","Volvo AC",1500,"bus.jpg"]
]
],

"kerala" => [
"title"=>"Kerala",
"tagline"=>"God’s Own Country",
"image"=>"kerala.jpeg",
"culture"=>"Kerala is known for backwaters, greenery and peace.",
"culture_img"=>"kerala1.jpg",

"gems"=>[
["Varkala Cliff","Kerala","varkala cliff.jpeg"]
],

"flights"=>[
["Delhi → Kochi","AI 202",5000,"flights.jpg"]
],

"hotels"=>[
["Backwater Resort","Alleppey",4000,"hotels.jpg"]
],

"buses"=>[
["Local Bus","Kerala",800,"bus.jpg"]
]
],

"rajasthan" => [
"title"=>"Rajasthan",
"tagline"=>"Land of Kings",
"image"=>"rajasthan.jpeg",
"culture"=>"Forts, palaces and royal heritage.",
"culture_img"=>"rajasthan1.jpeg",

"gems"=>[
["Kumbhalgarh Fort","Udaipur","kumbhalgarh.jpeg"]
],

"flights"=>[
["Mumbai → Jaipur","AI 101",4500,"flights.jpg"]
],

"hotels"=>[
["Royal Palace","Jaipur",6000,"hotels.jpg"]
],

"buses"=>[
["Delhi → Jaipur","AC Bus",900,"bus.jpg"]
]
],

"himachal" => [
"title"=>"Himachal",
"tagline"=>"Mountains & Snow",
"image"=>"himachal.jpeg",
"culture"=>"Himachal is famous for mountains and peaceful nature.",
"culture_img"=>"himachal1.jpg",

"gems"=>[
["Spiti Valley","Himachal","spiti.jpg"]
],

"flights"=>[
["Delhi → Kullu","6E 222",5500,"flights.jpg"]
],

"hotels"=>[
["Hill View","Manali",3000,"hotels.jpg"]
],

"buses"=>[
["Delhi → Manali","Volvo",1200,"bus.jpg"]
]
],

"dubai" => [
"title"=>"Dubai",
"tagline"=>"Luxury City",
"image"=>"dubai.jpeg",
"culture"=>"Modern luxury and desert culture.",
"culture_img"=>"dubai1.jpg",

"gems"=>[
["Desert Safari","Dubai","desert.jpeg"]
],

"flights"=>[
["Mumbai → Dubai","EK 501",12000,"flights.jpg"]
],

"hotels"=>[
["Burj Stay","Dubai",15000,"hotels.jpg"]
]
],

"singapore" => [
"title"=>"Singapore",
"tagline"=>"Clean & Modern",
"image"=>"singapore.jpeg",
"culture"=>"Singapore is known for modern lifestyle and food.",
"culture_img"=>"singapore1.webp",

"gems"=>[
["Sentosa Island","Singapore","sentosa.jpg"]
],

"flights"=>[
["Delhi → Singapore","SQ 401",15000,"flights.jpg"]
],

"hotels"=>[
["Marina Bay","Singapore",18000,"hotels.jpg"]
]
],

"bali" => [
"title"=>"Bali",
"tagline"=>"Island Paradise",
"image"=>"bali.jpeg",
"culture"=>"Bali has temples, beaches and culture.",
"culture_img"=>"bali1.jpg",

"gems"=>[
["Ubud","Bali","ubud.jpg"]
],

"flights"=>[
["Mumbai → Bali","GA 200",20000,"flights.jpg"]
],

"hotels"=>[
["Beach Villa","Bali",10000,"hotels.jpg"]
]
],

"italy" => [
"title"=>"Italy",
"tagline"=>"History & Art",
"image"=>"italy.jpeg",
"culture"=>"Italy is famous for history, food and architecture.",
"culture_img"=>"italy1.webp",

"gems"=>[
["Venice Canals","Italy","venice.webp"]
],

"flights"=>[
["Delhi → Rome","AZ 301",25000,"flights.jpg"]
],

"hotels"=>[
["Rome Central","Rome",12000,"hotels.jpg"]
]
]

];

/* VALIDATION */
if(!isset($data[$place])){
    echo "Invalid Destination";
    exit;
}

$d = $data[$place];
?>

<!DOCTYPE html>
<html>
<head>
<link rel="stylesheet" href="../css/style.css">
<title><?php echo $d['title']; ?></title>
</head>

<body>

<!-- HERO -->
<div class="hero" style="background-image:url('../images/<?php echo $d['image']; ?>')">
<div class="overlay">
<h1><?php echo $d['title']; ?></h1>
<p><?php echo $d['tagline']; ?></p>
</div>
</div>

<!-- CULTURE -->
<section>
<h2>Culture</h2>
<div class="culture">
<p><?php echo $d['culture']; ?></p>
<img src="../images/<?php echo $d['culture_img']; ?>">
</div>
</section>

<!-- GEMS -->
<section>
<h2>Hidden Gems</h2>
<div class="row">
<?php foreach($d['gems'] as $g){ ?>
<div class="card">
<img src="../images/<?php echo $g[2]; ?>">
<h3><?php echo $g[0]; ?></h3>
<p><?php echo $g[1]; ?></p>
</div>
<?php } ?>
</div>
</section>

<!-- FLIGHTS -->
<section>
<h2>Flights</h2>
<?php foreach($d['flights'] as $f){ ?>
<div class="list">
<img src="../images/<?php echo $f[3]; ?>">
<div>
<h3><?php echo $f[0]; ?></h3>
<p><?php echo $f[1]; ?></p>
</div>
<span>₹<?php echo $f[2]; ?></span>

<a href="confirm.php?type=Flight&place=<?php echo urlencode($d['title']); ?>&title=<?php echo urlencode($f[0]); ?>&price=<?php echo $f[2]; ?>">
Book Now
</a>

</div>
<?php } ?>
</section>

<!-- HOTELS -->
<section>
<h2>Hotels</h2>
<?php foreach($d['hotels'] as $h){ ?>
<div class="list">
<img src="../images/<?php echo $h[3]; ?>">
<div>
<h3><?php echo $h[0]; ?></h3>
<p><?php echo $h[1]; ?></p>
</div>
<span>₹<?php echo $h[2]; ?></span>

<a href="confirm.php?type=Hotel&place=<?php echo urlencode($d['title']); ?>&title=<?php echo urlencode($h[0]); ?>&price=<?php echo $h[2]; ?>">
Book Now
</a>

</div>
<?php } ?>
</section>

<!-- BUSES -->
<?php if(isset($d['buses'])){ ?>
<section>
<h2>Buses</h2>
<?php foreach($d['buses'] as $b){ ?>
<div class="list">
<img src="../images/<?php echo $b[3]; ?>">
<div>
<h3><?php echo $b[0]; ?></h3>
<p><?php echo $b[1]; ?></p>
</div>
<span>₹<?php echo $b[2]; ?></span>

<a href="confirm.php?type=Bus&place=<?php echo urlencode($d['title']); ?>&title=<?php echo urlencode($b[0]); ?>&price=<?php echo $b[2]; ?>">
Book Now
</a>

</div>
<?php } ?>
</section>
<?php } ?>

<!-- REVIEWS -->
<section>
<h2>Reviews</h2>
<div class="row">

<?php
$result = mysqli_query($conn, "SELECT * FROM reviews WHERE place='".$d['title']."'");

while($r = mysqli_fetch_assoc($result)){
?>
<div class="card">
<b><?php echo $r['user_email']; ?></b><br>

<?php
for($i=0; $i<$r['rating']; $i++){
    echo "⭐";
}
?>

<br>
<?php echo $r['review']; ?>
</div>
<?php } ?>

</div>
</section>

<!-- ADD REVIEW -->
<?php if(isset($_SESSION['user'])){ ?>
<section>
<h2>Add Review</h2>

<form method="POST" action="review.php" class="review-form">

<input type="hidden" name="place" value="<?php echo $d['title']; ?>">

<textarea name="review" required></textarea>

<select name="rating">
<option value="5">⭐⭐⭐⭐⭐</option>
<option value="4">⭐⭐⭐⭐</option>
<option value="3">⭐⭐⭐</option>
<option value="2">⭐⭐</option>
<option value="1">⭐</option>
</select>

<button type="submit">Submit</button>

</form>
</section>
<?php } ?>

</body>
</html>