<?php
// Filter lessons to only include videos
$video_data = array_filter($video_data, function($lesson) {
    return $lesson['lesson_type'] === 'video';
});
?>
<style>
    .playlist-container {
        max-height: 700px; /* Adjust this value to fit your layout */
        overflow-y: auto;
        padding-right: 15px; /* Space for scrollbar */
        position: relative;
    }
    /* Custom scrollbar styles */
    .playlist-container::-webkit-scrollbar {
        width: 5px; /* Width of the scrollbar */
    }
    
    .playlist-container::-webkit-scrollbar-track {
        background: #f1f1f1; /* Background of the track */
    }
    
    .playlist-container::-webkit-scrollbar-thumb {
        background: #888; /* Color of the scrollbar thumb */
        border-radius: 4px; /* Rounded corners for the thumb */
    }
    
    .playlist-container::-webkit-scrollbar-thumb:hover {
        background: #555; /* Darker color on hover */
    }
</style>
<div class="row px-md-5">
    <div class="col-md-8">
        <div class="bannerarea mb-4">
            <div>
                <div id="player" class="rounded-4 plyr__video-embed">
                    <!-- Video player container -->
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-between p-2 mt-2">
                <div class="w-100 row">
                    <div class="col-md-8">
                        <h4 id="lesson-title" class="mb-1"></h4>
                        <p id="lesson-summary"></p>
                        <p id="lesson-duration"></p>
                    </div>
                    <div class="d-flex align-items-center justify-content-between col-md-4">
                        <div class="course-item">
                            <a href="<?=base_url('app/materials/index/'.$lesson_id)?>"  target="_blank" >
                                <div class="rounded-pill border border-dark-subtle border-1 px-2">
                                    <i class="ri-file-copy-line fs-1"></i>
                                </div>
                            </a>
                            <p class="text-center mt-2">Materials</p>
                        </div>
                        <div class="course-item">
                            <a href="#">
                                <div class="rounded-circle border border-dark-subtle px-2 border-1">
                                    <i class="ri-share-forward-line fs-1"></i>
                                </div>
                            </a>
                            <p class="text-center mt-2">Share</p>
                        </div>
                        <div class="course-item">
                            <a href="#">
                                <div class="rounded-circle border border-dark-subtle px-2 border-1">
                                    <i class="ri-whatsapp-line fs-1"></i>
                                </div>
                            </a>
                            <p class="text-center mt-2">Doubts</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="d-flex align-items-center justify-content-evenly"></div>
        </div>
    </div>
    <div class="col-md-4 px-md-5">
        <h1>Playlist</h1>
        <div class="playlist-container">
            <?php if (!empty($video_data)) { ?>
                <?php foreach ($video_data as $key => $lesson) { ?>
                    <div class="lesson-card mb-3 d-flex align-items-center justify-content-between" onclick="loadLesson(<?= htmlspecialchars(json_encode($lesson), ENT_QUOTES, 'UTF-8') ?>)">
                        <div class="d-flex align-items-center">
                            <div class="lesson-number"><?= $key + 1 ?></div>
                            <div class="lesson-title mx-3"><?= $lesson['title'] ?></div>
                        </div>
                        <div class="lesson-icon">
                            <i class="ri-play-circle-fill"></i>
                        </div>
                    </div>
                <?php } ?>
            <?php } else { ?>
                <p>No Lessons available.</p>
            <?php } ?>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const lessons = <?= json_encode($video_data) ?>;
    if (lessons.length > 0) {
        // Load the first video by default
        loadLesson(lessons[0]);
    }

    // Initialize Plyr with additional controls for playback speed and quality
    window.playerInstance = new Plyr('#player', { 
        controls: [
            'play', 
            'progress', 
            'current-time', 
            'mute', 
            'volume', 
            'captions', 
            'settings', 
            'fullscreen'
        ],
        settings: ['captions', 'quality', 'speed'],
        quality: {
            default: 720,
            options: [4320, 2880, 2160, 1440, 1080, 720, 480, 360, 240],
        },
        speed: {
            selected: 1,
            options: [0.5, 0.75, 1, 1.25, 1.5, 2],
        },
    });
});

function loadLesson(lesson) {
    const playerContainer = document.getElementById('player');
    const title = document.getElementById('lesson-title');
    const summary = document.getElementById('lesson-summary');
    const duration = document.getElementById('lesson-duration');

    // Clear previous lesson details
    title.textContent = '';
    summary.textContent = '';
    duration.textContent = '';

    if (lesson.lesson_type === 'video') {
        let videoSrc = '';
        if (lesson.video_type === 'vimeo') {
            videoSrc = `https://player.vimeo.com/video/${lesson.video_url.split('/').pop()}`;
        } else if (lesson.video_type === 'youtube') {
            videoSrc = `https://www.youtube.com/embed/${lesson.video_url.split('v=')[1]}`;
        }

        // Set iframe source
        playerContainer.innerHTML = `<iframe src="${videoSrc}" allowfullscreen allow="autoplay; encrypted-media" class="rounded-4 responsive-iframe"></iframe>`;

        // Reinitialize Plyr to pick up new iframe
        if (window.playerInstance) {
            window.playerInstance.destroy();
        }
        window.playerInstance = new Plyr('#player', { 
            controls: [
                'play', 
                'progress', 
                'current-time', 
                'mute', 
                'volume', 
                'captions', 
                'settings', 
                'fullscreen'
            ],
            settings: ['captions', 'quality', 'speed'],
            quality: {
                default: 720,
                options: [4320, 2880, 2160, 1440, 1080, 720, 480, 360, 240],
            },
            speed: {
                selected: 1,
                options: [0.5, 0.75, 1, 1.25, 1.5, 2],
            },
        });

        // Show lesson details
        title.textContent = lesson.title;
        summary.textContent = lesson.summary || '';
        duration.textContent = lesson.duration || '';

    } else {
        console.log('Not a video type');
    }
}


</script>
