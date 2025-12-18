<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($title) ? $title . " | Blues & Boy's" : "Blues & Boy's - Blog sur le Blues" }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Blues & Boy's - Votre destination pour découvrir l'univers du Blues. Des articles passionnants sur l'histoire, les artistes et la culture blues.">
    <meta name="theme-color" content="#0a1628">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    
    <!-- Preconnect pour les polices Google -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    
    @vite(["resources/css/normalize.css", "resources/css/app.css", "resources/js/app.js"])
</head>
<body>
    @include('components.navbar')

    @include('components.characteristics-menu')

    <main class="main-content">
        @yield("contenu")
    </main>

    @include('components.footer')
    
    <script>
        // Audio player functions
        window.toggleAudio = function(articleId) {
            const audio = document.getElementById(`audio-${articleId}`);
            const playBtn = audio.parentElement.querySelector('.audio-play-btn');
            const playIcon = playBtn.querySelector('.play-icon');
            const pauseIcon = playBtn.querySelector('.pause-icon');
            
            if (audio.paused) {
                document.querySelectorAll('audio').forEach(a => {
                    if (a.id !== `audio-${articleId}` && !a.paused) {
                        a.pause();
                        const otherBtn = a.parentElement.querySelector('.audio-play-btn');
                        otherBtn.querySelector('.play-icon').style.display = 'block';
                        otherBtn.querySelector('.pause-icon').style.display = 'none';
                    }
                });
                
                audio.play();
                playIcon.style.display = 'none';
                pauseIcon.style.display = 'block';
            } else {
                audio.pause();
                playIcon.style.display = 'block';
                pauseIcon.style.display = 'none';
            }
        };

        window.toggleMute = function(articleId) {
            const audio = document.getElementById(`audio-${articleId}`);
            const volumeBtn = audio.parentElement.querySelector('.audio-volume-btn');
            const volumeIcon = volumeBtn.querySelector('.volume-icon');
            const muteIcon = volumeBtn.querySelector('.mute-icon');
            
            audio.muted = !audio.muted;
            
            if (audio.muted) {
                volumeIcon.style.display = 'none';
                muteIcon.style.display = 'block';
            } else {
                volumeIcon.style.display = 'block';
                muteIcon.style.display = 'none';
            }
        };

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('audio').forEach(audio => {
                const articleId = audio.id.replace('audio-', '');
                const progressBar = document.getElementById(`progress-${articleId}`);
                const progressFill = document.getElementById(`progress-fill-${articleId}`);
                const currentTime = document.getElementById(`current-time-${articleId}`);
                const duration = document.getElementById(`duration-${articleId}`);
                const playBtn = audio.parentElement.querySelector('.audio-play-btn');
                const playIcon = playBtn?.querySelector('.play-icon');
                const pauseIcon = playBtn?.querySelector('.pause-icon');
                
                function formatTime(seconds) {
                    const mins = Math.floor(seconds / 60);
                    const secs = Math.floor(seconds % 60);
                    return `${mins}:${secs.toString().padStart(2, '0')}`;
                }
                
                audio.addEventListener('timeupdate', function() {
                    const progress = (audio.currentTime / audio.duration) * 100;
                    if (progressFill) progressFill.style.width = progress + '%';
                    if (currentTime) currentTime.textContent = formatTime(audio.currentTime);
                });
                
                audio.addEventListener('loadedmetadata', function() {
                    if (duration) duration.textContent = formatTime(audio.duration);
                });
                
                if (progressBar) {
                    progressBar.addEventListener('click', function(e) {
                        const rect = progressBar.getBoundingClientRect();
                        const percent = (e.clientX - rect.left) / rect.width;
                        audio.currentTime = percent * audio.duration;
                    });
                }
                
                audio.addEventListener('ended', function() {
                    if (playIcon) playIcon.style.display = 'block';
                    if (pauseIcon) pauseIcon.style.display = 'none';
                    if (progressFill) progressFill.style.width = '0%';
                });
            });
        });
    </script>
</body>
</html>
