<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Mathrushree Fertility Center | Best IVF & Mother Care in India</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="css/style.css" rel="stylesheet"/>

</head>
<body class="bg-[#fdf2f8] text-gray-800">
<?php include 'header.php'; ?>

<style>
    body { font-family: "Poppins", sans-serif; }

    .bread-crumb { padding: 20px; font-size: 15px; }
    .bread-crumb a { text-decoration: none; color: #be0056; }

    .title h1 { text-align: center; margin-top: 10px; font-size: 32px; font-weight: 700; }

    .description p { text-align: center; margin-bottom: 25px; font-size: 18px; }

    .multi-slider-container {
        position: relative;
        overflow: hidden;
        width: 92%;
        margin: auto;
    }

    .multi-slider {
        display: flex;
        gap: 18px;
        overflow-x: auto;
        scroll-behavior: smooth;
        scrollbar-width: none;
        padding: 15px 0;
    }
    .multi-slider::-webkit-scrollbar { display: none; }

    .multi-slide { min-width: 300px; cursor: pointer; }

    .video-thumbnail { position: relative; }
    .video-thumbnail img {
        width: 100%;
        border-radius: 12px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    .play-button {
        position: absolute;
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        font-size: 45px;
        background: rgba(0, 0, 0, 0.4);
        padding: 15px;
        color: white;
        border-radius: 50%;
    }

    .prev, .next {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        background: #be0056;
        border: none;
        padding: 12px 18px;
        font-size: 24px;
        color: white;
        border-radius: 8px;
        cursor: pointer;
        opacity: 0.9;
    }
    .prev { left: 0; }
    .next { right: 0; }

    /* YouTube Popup */
    .popup-bg {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background: rgba(0,0,0,0.7);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 9999;
    }
    .popup-box {
        width: 90%;
        max-width: 750px;
    }
    .popup-box iframe {
        width: 100%;
        height: 420px;
        border-radius: 8px;
    }
</style>

<div class="bread-crumb">
<a href="">Home</a> / <a href="#" class="last">Success Stories</a>
</div>

<div class="title"><h1>Our Success Stories</h1></div>
<div class="description"><p>Here are some of our best success stories.</p></div>

<div class="multi-slider-container" id="slider3">
    <div class="multi-slider">

        <!-- 🔽 Success Story Slides – Add Unlimited Below -->
     <div class='multi-slide doc_photo'>
            <div class='video-thumbnail' data-video-url='https://youtu.be/4Ck72pnf31w?si=qTtLoSXfdasi0tNi'>
                <img src='https://www.youtube.com/watch?v=0i8RIUkIaDY'>
                <div class='play-button'>&#9658;</div>
            </div>
        </div>
        <div class='multi-slide doc_photo'><div class='video-thumbnail' data-video-id='CFXI12oDi-c'><img src='https://ferty9.com/wp-content/uploads/2025/03/success-story-2.jpg'><div class='play-button'>&#9658;</div></div></div>
        <div class='multi-slide doc_photo'><div class='video-thumbnail' data-video-id='4toz2EuvZ7Y'><img src='https://ferty9.com/wp-content/uploads/2025/03/success-story-3.jpg'><div class='play-button'>&#9658;</div></div></div>
        
        <!-- 🔼 End — Add More Anytime -->

    </div>

    <button class="prev" onclick="slidePrev()">&#10094;</button>
    <button class="next" onclick="slideNext()">&#10095;</button>
</div>

<!-- Popup for Video -->
<div class="popup-bg" id="popup-video">
    <div class="popup-box">
        <iframe src="" allowfullscreen id="videoFrame"></iframe>
    </div>
</div>

<script>
const slider = document.querySelector("#slider3 .multi-slider");

function slideNext() {
    slider.scrollBy({ left: slider.offsetWidth * 0.95, behavior: "smooth" });
}
function slidePrev() {
    slider.scrollBy({ left: -slider.offsetWidth * 0.95, behavior: "smooth" });
}

// Autoplay
setInterval(() => {
    slideNext();
    if (slider.scrollLeft + slider.offsetWidth >= slider.scrollWidth - 10) {
        slider.scrollTo({ left: 0, behavior: "smooth" });
    }
}, 3000);

// Popup video open
document.querySelectorAll(".video-thumbnail").forEach(item => {
    item.addEventListener("click", () => {
        let videoId = item.getAttribute("data-video-id");
        document.getElementById("videoFrame").src =
         "https://www.youtube.com/embed/" + videoId + "?autoplay=1";
        document.getElementById("popup-video").style.display = "flex";
    });
});

// Close popup when clicking outside
document.getElementById("popup-video").addEventListener("click", () => {
    document.getElementById("videoFrame").src = "";
    document.getElementById("popup-video").style.display = "none";
});
</script>

<?php include 'footer.php'; ?>
