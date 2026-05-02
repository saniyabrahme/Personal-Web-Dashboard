<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: index.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&family=Handlee&display=swap" rel="stylesheet">
    <link rel = "stylesheet" href = "../css/styles.css">
</head>
<body class = "body">
    <div class = "ver-div">
        <div class = "side-heading">Your Personal Space</div>

        <div class = "side-divs side-clickable">
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="profile-icon bi bi-person-circle" viewBox="0 0 16 16">
                <path d="M11 6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                <path fill-rule="evenodd" d="M0 8a8 8 0 1 1 16 0A8 8 0 0 1 0 8m8-7a7 7 0 0 0-5.468 11.37C3.242 11.226 4.805 10 8 10s4.757 1.225 5.468 2.37A7 7 0 0 0 8 1"/>
            </svg>
            Profile
        </div>
        <div class = "side-divs side-clickable" id = "toggleMode">
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="profile-icon bi bi-circle-half" viewBox="0 0 16 16">
                <path d="M8 15A7 7 0 1 0 8 1zm0 1A8 8 0 1 1 8 0a8 8 0 0 1 0 16"/>
            </svg>
            Toggle Mode
        </div>
        <div class = "side-divs side-weather">
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="profile-icon bi bi-clock" viewBox="0 0 16 16">
                <path d="M8 3.5a.5.5 0 0 0-1 0V9a.5.5 0 0 0 .252.434l3.5 2a.5.5 0 0 0 .496-.868L8 8.71z"/>
                <path d="M8 16A8 8 0 1 0 8 0a8 8 0 0 0 0 16m7-8A7 7 0 1 1 1 8a7 7 0 0 1 14 0"/>
            </svg>
            Current Time
        </div>
        <div class = "side-divs side-date">
            <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="profile-icon bi bi-calendar" viewBox="0 0 16 16">
                <path d="M3.5 0a.5.5 0 0 1 .5.5V1h8V.5a.5.5 0 0 1 1 0V1h1a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2H2a2 2 0 0 1-2-2V3a2 2 0 0 1 2-2h1V.5a.5.5 0 0 1 .5-.5M1 4v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1V4z"/>
            </svg>
            Current Date
        </div>

    </div>

    <div class = "main-body" id = "mainBody">
        <div class = "heading" id = "heading">Welcome, <?php echo htmlspecialchars($_SESSION["username"]); ?>!</div>
        <div class = "dashboard">
            <div class = "box" style = "display:flex; flex-direction:column; align-items:center; justify-content:center;"><img src = "https://cdn-icons-png.freepik.com/256/10028/10028415.png?semt=ais_hybrid" height = "50%"><a href = "../php/todo.php"><h2>Your Tasks</h2></a></div>

            <div class = "box" style = "display:flex; flex-direction:column; align-items:center; justify-content:center;"><img src = "https://cdn-icons-png.flaticon.com/512/4371/4371313.png" height = "50%"><h2><a href = "../services/journal.html">Journal</a></h2></div>
            <div class = "box" style = "display:flex; flex-direction:column; align-items:center; justify-content:center;"><img src = "https://cdn-icons-png.flaticon.com/512/781/781831.png" height = "50%"><h2><a href = "../services/budget.html">Your Budget</a></h2></div>
                <div class = "box" style = "display:flex; flex-direction:column; align-items:center; justify-content:center;"><img src = "https://cdn-icons-png.flaticon.com/512/2425/2425541.png" height = "50%"><h2><a href = "../fileupload.php">Files</a></h2></div>
            <div class = "box"><h2></h2></div>
            <div class = "box"><h2></h2></div>            
            <div class = "box"><h2>Today's Tasks</h2></div>
            <div class = "box"><h2>Your Favorite Songs</h2></div>
        </div>
        <div class = "music-controller">
            <!-- <div class = "song-photo">
                <div class = "song-icon"></div>
            </div> -->
            <!-- <div class = "song-title">
                Song Title
            </div> -->
            <!-- <div class = "controls"> -->

            <button onclick="playPrevious()" style = "border: none; background-color: transparent; display: flex; align-items:center; justify-content:center; margin-right: 15px"><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="#446c80" class="music-controls bi bi-skip-backward-fill" viewBox="0 0 16 16">
                    <path d="M.5 3.5A.5.5 0 0 0 0 4v8a.5.5 0 0 0 1 0V8.753l6.267 3.636c.54.313 1.233-.066 1.233-.697v-2.94l6.267 3.636c.54.314 1.233-.065 1.233-.696V4.308c0-.63-.693-1.01-1.233-.696L8.5 7.248v-2.94c0-.63-.692-1.01-1.233-.696L1 7.248V4a.5.5 0 0 0-.5-.5"/>
                </svg>
            </button>
                <button onclick="playNext()" style = "border: none; background-color: transparent; display: flex; align-items:center; justify-content:center; margin-right: 20px"><svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="#446c80" class="music-controls bi bi-skip-forward-fill" viewBox="0 0 16 16">
                    <path d="M15.5 3.5a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-1 0V8.753l-6.267 3.636c-.54.313-1.233-.066-1.233-.697v-2.94l-6.267 3.636C.693 12.703 0 12.324 0 11.693V4.308c0-.63.693-1.01 1.233-.696L7.5 7.248v-2.94c0-.63.693-1.01 1.233-.696L15 7.248V4a.5.5 0 0 1 .5-.5"/>
                  </svg>
                </button>


                <!-- <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="#446c80" class="music-controls bi bi-skip-backward-fill" viewBox="0 0 16 16">
                    <path d="M.5 3.5A.5.5 0 0 0 0 4v8a.5.5 0 0 0 1 0V8.753l6.267 3.636c.54.313 1.233-.066 1.233-.697v-2.94l6.267 3.636c.54.314 1.233-.065 1.233-.696V4.308c0-.63-.693-1.01-1.233-.696L8.5 7.248v-2.94c0-.63-.692-1.01-1.233-.696L1 7.248V4a.5.5 0 0 0-.5-.5"/>
                </svg> -->
                <!-- <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="#233d49" class="music-controls bi bi-pause-circle-fill" viewBox="0 0 16 16">
                    <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0M6.25 5C5.56 5 5 5.56 5 6.25v3.5a1.25 1.25 0 1 0 2.5 0v-3.5C7.5 5.56 6.94 5 6.25 5m3.5 0c-.69 0-1.25.56-1.25 1.25v3.5a1.25 1.25 0 1 0 2.5 0v-3.5C11 5.56 10.44 5 9.75 5"/>
                </svg> -->

                <!-- <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="#446c80" class="music-controls bi bi-skip-forward-fill" viewBox="0 0 16 16">
                    <path d="M15.5 3.5a.5.5 0 0 1 .5.5v8a.5.5 0 0 1-1 0V8.753l-6.267 3.636c-.54.313-1.233-.066-1.233-.697v-2.94l-6.267 3.636C.693 12.703 0 12.324 0 11.693V4.308c0-.63.693-1.01 1.233-.696L7.5 7.248v-2.94c0-.63.693-1.01 1.233-.696L15 7.248V4a.5.5 0 0 1 .5-.5"/>
                  </svg> -->
            <!-- </div> -->
            <div class = "bar">

                                <audio id="audioPlayer" controls style="width: 100%;">                </audio>

            </div>
            <!-- <div class = "volume">
                <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="#446c80" class="music-controls bi bi-volume-up-fill" viewBox="0 0 16 16">
                    <path d="M11.536 14.01A8.47 8.47 0 0 0 14.026 8a8.47 8.47 0 0 0-2.49-6.01l-.708.707A7.48 7.48 0 0 1 13.025 8c0 2.071-.84 3.946-2.197 5.303z"/>
                    <path d="M10.121 12.596A6.48 6.48 0 0 0 12.025 8a6.48 6.48 0 0 0-1.904-4.596l-.707.707A5.48 5.48 0 0 1 11.025 8a5.48 5.48 0 0 1-1.61 3.89z"/>
                    <path d="M8.707 11.182A4.5 4.5 0 0 0 10.025 8a4.5 4.5 0 0 0-1.318-3.182L8 5.525A3.5 3.5 0 0 1 9.025 8 3.5 3.5 0 0 1 8 10.475zM6.717 3.55A.5.5 0 0 1 7 4v8a.5.5 0 0 1-.812.39L3.825 10.5H1.5A.5.5 0 0 1 1 10V6a.5.5 0 0 1 .5-.5h2.325l2.363-1.89a.5.5 0 0 1 .529-.06"/>
                </svg>
            </div> -->
        </div>
    </div>

    <script src = "../script/script.js"></script>
    <script>
    const songs = [
      { title: "Redrum - 21 Savage", src: "../songs/21 Savage - redrum.mp3" },
      { title: "Goosebumps - Travis Scott", src: "../songs/Travis Scott - goosebumps ft. Kendrick Lamar.mp3" },
      { title: "Cinnamon Girl - Lana Del Rey", src: "../songs/Lana Del Rey - Cinnamon Girl.mp3" },
      { title: "Rather Lie - Playboi Carti", src: "../songs/Playboi Carti & The Weeknd - RATHER LIE.mp3" },
      { title: "Seoul City - Jennie", src: "../songs/JENNIE - Seoul City.mp3" },
      { title: "Highest In The Room - Travis Scott", src: "../songs/Travis Scott - HIGHEST IN THE ROOM.mp3" },
      { title: "Desi Kalakaar - Honey Singh", src: "../songs/Desi Kalakaar.mp3" },
      { title: "Brown Rang - Honey Singh", src: "../songs/Brown Rang.mp3" },
      { title: "Deep In The Water - Don Toliver", src: "../songs/Don Toliver - DEEP IN THE WATER.mp3" },
      { title: "Timeless - The Weeknd", src: "../songs/The Weeknd, Playboi Carti - Timeless.mp3" },
      { title: "Trance - Travis Scott", src: "../songs/Trance.mp3" },
      { title: "West Coast - Lana Del Rey", src: "../songs/Lana Del Rey - West Coast.mp3" },
      { title: "Not Like Us - Kendrick Lamar", src: "../songs/Kendrick Lamar - Not Like Us.mp3" },
      { title: "House of Balloons - The Weeknd", src: "../songs/The Weeknd - House Of Balloons  Glass Table Girls.mp3" },
      { title: "Fantasy - Kali Uchis", src: "../songs/Fantasy.mp3" },
      { title: "I KNOW? - Travis Scott", src: "../songs/Travis Scott - I KNOW ?.mp3" },
      { title: "Summertime Sadness - Lana Del Rey", src: "../songs/Lana Del Rey - Summertime Sadness.mp3" }
    ];

    const audioPlayer = document.getElementById("audioPlayer");
    const songListElement = document.getElementById("songList");
    let currentIndex = 0;

    // Load song list
    songs.forEach((song, index) => {
      const li = document.createElement("li");
      li.innerHTML = `<a href="#" onclick="playSong(${index}); return false;">${song.title}</a>`;
      songListElement.appendChild(li);
    });

    // Play selected song
    function playSong(index) {
      currentIndex = index;
      audioPlayer.src = songs[currentIndex].src;
      audioPlayer.play();
    }

    // Next song
    function playNext() {
      currentIndex = (currentIndex + 1) % songs.length;
      playSong(currentIndex);
    }

    // Previous song
    function playPrevious() {
      currentIndex = (currentIndex - 1 + songs.length) % songs.length;
      playSong(currentIndex);
    }

    // Auto play next when current ends
    audioPlayer.addEventListener("ended", playNext);
  </script>


    <script>
// fetch("retrieve.php")
//     .then(response => response.json())
//     .then(data => {
//         console.log("Fetched Data:", data); // Debugging

//         let table = document.getElementById("heading"); // Corrected ID

//         if (data.length > 0) {
//             let row = data[0];

//             heading.innerHTML = `
// 		Welcome, ${row.name}
//             `;
//         } else {
//             console.warn("No data found for the given ID.");
//         }
//     })
//     .catch(error => console.error("Error fetching data:", error));

        const today = new Date();
        const formattedDate = today.toISOString().split('T')[0];
        document.querySelector(".side-date").textContent = formattedDate;

        const apiKey = "da51f3a23f5aaae5dedf1ce58c823b51"; // Replace with your OpenWeather API key

// Function to get user's location
function getWeather() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(position => {
            const lat = position.coords.latitude;
            const lon = position.coords.longitude;
            fetchWeather(lat, lon);
        }, error => {
            document.getElementsByClassName("side-weather").innerHTML = "Location access denied.";
        });
    } else {
        document.getElementsByClassName("side-weather").innerHTML = "Geolocation is not supported.";
    }
}

// Fetch weather data from OpenWeather API
function fetchWeather(lat, lon) {
    const url = `https://api.openweathermap.org/data/2.5/weather?lat=${lat}&lon=${lon}&appid=${apiKey}&units=metric`;

    console.log(`https://api.openweathermap.org/data/2.5/weather?lat=${lat}&lon=${lon}&appid=${apiKey}&units=metric`);

    fetch(url)
        .then(response => response.json())
        .then(data => {
            const weatherInfo = `
                <p>${data.main.temp}°C</p>
                <p>${data.weather[0].description}</p>
            `;
            document.querySelector(".side-weather").innerHTML = weatherInfo;
        })
        .catch(error => {
            document.querySelector(".side-weather").innerHTML = "Error fetching weather data.";
        });
}

// Call function on page load
getWeather();

    </script>
</body>
</html>
