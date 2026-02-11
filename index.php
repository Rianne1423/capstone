<?php
include 'config.php';
session_start();

// Initialize search history in the session if not already set
if (!isset($_SESSION['search_history'])) {
    $_SESSION['search_history'] = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="./style/index.css">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <title>Language Translator</title>
    <style>
        html, body {
            height: 100%;
            min-height: 100vh;
            margin: 0;
            padding: 0;
            overflow: hidden; 
        }
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #D6E4F0;
            display: flex;
            flex-direction: column;
        }
        .top-bar {
            background-color: #061643;
            padding: 1rem;
            border-bottom: 1px solid #D6E4F0;
        }
        .top-bar a {
            color: #D6E4F0;
            font-size: 1.5rem;
            text-decoration: none;
        }
        #searchCard {
            background-color: #2F56A6;
            border: none;
            border-radius: 1rem;
            color: #D6E4F0;
        }
        .form-control.search-bar {
            background-color: #D6E4F0;
            color: #061643;
            border-radius: 0.5rem;
            border: 1px solid #2F56A6;
        }
        .result-container {
            background-color: #2F56A6;
            border-radius: 1rem;
            padding: 1rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            color: #D6E4F0;
            word-break: break-word;
        }
        .scrolldata {
            flex: 1 1 auto;
            min-height: 150px;
            max-height: 45vh;
            overflow-y: auto;
            padding-right: 10px;
        }
        .main-content, .main-content-meaning {
            flex: 0 1 auto;
            display: flex;
            flex-direction: column;
            justify-content: flex-start;
        }
        #searchSection { margin-top: 10px; }

        /* Floating Background */
        #container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            z-index: -1;
        }
        .letter {
            position: absolute;
            font-weight: 700;
            opacity: 0;
            animation: floatRotate 7s infinite ease-in-out, fadeInOut 3s infinite alternate;
        }
        @keyframes floatRotate {
            0% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-40px) rotate(20deg); }
            100% { transform: translateY(0) rotate(0deg); }
        }
        @keyframes fadeInOut {
            0% { opacity: 0;}
            100% { opacity: 0.35;}
        }

        .input-group .form-control, .input-group .btn, .input-group .input-group-text {
            height: 48px;
        }
    </style>
</head>

<body>
    <?php include './include/aside2.php'; ?>

    <div class="top-bar d-flex justify-content-between align-items-center">
        <a class="text-light" id="toggle-sidebar" href="#">
            <span class="material-symbols-outlined">menu</span>
        </a>
    </div>

    <div class="main-content">
        <div id="searchSection" class="container">
            <div class="card p-4 shadow-sm" id="searchCard">
                <h4 class="text-center mb-4">Enter a Word to Translate</h4>
                <div class="input-group flex-nowrap">
                    <span class="input-group-text" style="background:#D6E4F0; border:1px solid #2F56A6;">
                        <span class="material-symbols-outlined" style="color:#061643;">search</span>
                    </span>
                    <input id="searchInput" class="form-control search-bar" type="search" placeholder="Search here..." autocomplete="off">
                    <button type="button" id="voiceSearchButton" class="btn btn-secondary d-flex align-items-center">
                        <span class="material-symbols-outlined">mic</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="main-content-meaning">
        <div id="searchSection" class="container">
            <div class="card p-4 shadow-sm" id="searchCard">
                <h4 class="text-center mb-4">Search Results:</h4>
                <div class="scrolldata" id="liveResults">
                    <p class="text-center">Start typing to see translations...</p>
                </div>
            </div>
        </div>
    </div>

    <div id="container"></div>

    <script>
        // Floating Letters Logic
        const container = document.getElementById('container');
        const letters = "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        for (let i = 0; i < 60; i++) {
            const letter = document.createElement('span');
            letter.classList.add('letter');
            letter.textContent = letters[Math.floor(Math.random() * letters.length)];
            letter.style.left = Math.random() * 100 + "vw";
            letter.style.top = Math.random() * 100 + "vh";
            letter.style.fontSize = (30 + Math.random() * 60) + "px";
            letter.style.color = ["#2F56A6", "#061643", "#FFFFFF"][Math.floor(Math.random() * 3)];
            letter.style.animationDelay = (Math.random() * 5) + "s";
            container.appendChild(letter);
        }

        document.addEventListener("DOMContentLoaded", function () {
            const searchInput = document.getElementById("searchInput");
            const liveResults = document.getElementById("liveResults");

            // AJAX Search logic
            searchInput.addEventListener("input", function() {
                const query = this.value.trim();
                
                if (query.length > 0) {
                    fetch('fetch_results.php', {
                        method: 'POST',
                        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                        body: 'searchInput=' + encodeURIComponent(query)
                    })
                    .then(response => response.text())
                    .then(data => {
                        liveResults.innerHTML = data;
                    });
                } else {
                    liveResults.innerHTML = '<p class="text-center">Start typing to see translations...</p>';
                }
            });

            // Delegated Audio logic (works for dynamic AJAX content)
            document.body.addEventListener("click", function (e) {
                if (e.target.closest(".play-voice")) {
                    const btn = e.target.closest(".play-voice");
                    const text = btn.getAttribute("data-text");
                    const utterance = new SpeechSynthesisUtterance(text);
                    utterance.lang = "fil-PH"; 
                    speechSynthesis.speak(utterance);
                }
            });

            // Voice Recognition
            if ('webkitSpeechRecognition' in window) {
                const recognition = new webkitSpeechRecognition();
                document.getElementById("voiceSearchButton").onclick = () => recognition.start();
                recognition.onresult = (event) => {
                    searchInput.value = event.results[0][0].transcript;
                    searchInput.dispatchEvent(new Event('input')); // Trigger AJAX
                };
            }

            // Sidebar Toggle
            document.getElementById("toggle-sidebar").addEventListener("click", function (e) {
                e.preventDefault();
                document.getElementById("sidebar")?.classList.toggle("collapsed");
            });
        });
    </script>
</body>
</html>