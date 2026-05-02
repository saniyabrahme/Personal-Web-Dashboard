
    document.getElementById("toggleMode").addEventListener("click", function() {
        document.querySelector(".main-body").classList.toggle("body-dark");
        document.querySelector(".ver-div").classList.toggle("ver-div-dark");
        document.querySelector("body").classList.toggle("ver-div-dark");
        document.querySelector(".side-heading").classList.toggle("side-heading-dark");
        document.querySelector(".heading").classList.toggle("heading-dark");
        document.querySelector(".music-controller").classList.toggle("music-controller-dark"); 
        document.querySelector(".bar").classList.toggle("bar-dark");
        document.querySelector(".song-title").classList.toggle("song-title-dark");
        document.querySelector(".dashboard").classList.toggle("dashboard-dark");

        document.querySelectorAll(".side-clickable").forEach(sideClickables => {
            sideClickables.classList.toggle("side-clickable-dark");
        })

        document.querySelectorAll(".side-divs").forEach(sideDiv => {
            sideDiv.classList.toggle("side-divs-dark");
        });
        document.querySelectorAll(".box").forEach(box => {
            box.classList.toggle("box-dark");
        });
        document.querySelectorAll(".music-controls").forEach(control => {
            control.classList.toggle("music-controls-dark")
        });
    })


async function fetchPlaylists() {
    try {
        const response = await fetch('http://localhost:3000/playlists');
        const data = await response.json();

        console.log(data); // Debugging: Check the API response

        const playlistContainer = document.getElementById('playlist-container');
        playlistContainer.innerHTML = ''; // Clear existing content

        data.items.forEach(playlist => {
            const playlistElement = document.createElement('div');
            playlistElement.innerHTML = `
                <h3>${playlist.name}</h3>
                <img src="${playlist.images[0]?.url || 'default.jpg'}" width="200">
                <button onclick="playPlaylist('${playlist.uri}')">Play</button>
            `;
            playlistContainer.appendChild(playlistElement);
        });
    } catch (error) {
        console.error('Error fetching playlists:', error);
    }
}


