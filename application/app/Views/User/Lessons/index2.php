<div class="row px-md-5">
        <div class="col-md-8">
            <div class="bannerarea mb-4">
                <div class="video-container">
                    <video
                        id="video-player"
                        class="video-js vjs-default-skin video-player"
                        controls
                        preload="auto"
                    ></video>
                </div>
                <div class="d-flex align-items-center justify-content-between p-2 mt-2">
                    <div class="w-100 row">
                        <div class="col-md-8">
                            <h4 id="video-title" class="mb-1"><?= htmlspecialchars($video_data[0]['title']); ?></h4>
                            <p id="video-summary"><?= htmlspecialchars($video_data[0]['summary']); ?></p>
                            <p id="video-duration"><?= htmlspecialchars($video_data[0]['duration']); ?></p>
                        </div>
                        <div class="d-flex align-items-center justify-content-between col-md-4">
                            <div class="course-item">
                                <a href="#">
                                    <div class="rounded-pill border border-dark-subtle border-1 px-2">
                                        <i class="ri-file-copy-line fs-1"></i>
                                    </div>
                                </a>
                                <p class="text-center mt-2">Document</p>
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
            </div>
        </div>
        <div class="col-md-4 px-md-5">
            <?php 
            $videoIndex = 1;
            foreach ($video_data as $index => $video) {
                if ($video['lesson_type'] != 'video') continue; // Skip non-video lessons
            ?>
                <div class="lesson-card mb-3 d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center">
                        <div class="lesson-number"><?= $videoIndex++; ?></div>
                        <div class="lesson-title mx-3"><?= htmlspecialchars($video['title']); ?></div>
                    </div>
                    <div class="lesson-icon">
                        <i class="ri-play-circle-fill play-video" data-video-url="<?= htmlspecialchars($video['video_url']); ?>" data-title="<?= htmlspecialchars($video['title']); ?>" data-summary="<?= htmlspecialchars($video['summary']); ?>" data-duration="<?= htmlspecialchars($video['duration']); ?>"></i>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <script>
    // Initialize the Video.js player with Vimeo tech
    var player = videojs('video-player', {
        techOrder: ['vimeo'],
        controls: true,
        width: '100%',
        height: '400px'
    });

    // Function to extract Vimeo ID from URL
    function extractVimeoId(url) {
        var matches = url.match(/vimeo\.com\/(\d+)/);
        return matches ? matches[1] : null;
    }

    // Function to update the video player source and details
    function updateVideoPlayer(videoUrl, title, summary, duration) {
        var videoId = extractVimeoId(videoUrl);
        if (videoId) {
            console.log('Updating video player with ID:', videoId); // Debugging line
            player.src({ type: 'video/vimeo', src: videoId });
            document.getElementById('video-title').innerText = title;
            document.getElementById('video-summary').innerText = summary;
            document.getElementById('video-duration').innerText = duration;
            player.play().catch(function(error) {
                console.error('Error playing video:', error); // Debugging line
            });
        } else {
            console.error('Invalid Vimeo ID:', videoUrl); // Debugging line
        }
    }

    // Set the default video on page load
    document.addEventListener('DOMContentLoaded', function() {
        var defaultVideoUrl = '<?= htmlspecialchars($video_data[0]['video_url']); ?>';
        var defaultTitle = '<?= htmlspecialchars($video_data[0]['title']); ?>';
        var defaultSummary = '<?= htmlspecialchars($video_data[0]['summary']); ?>';
        var defaultDuration = '<?= htmlspecialchars($video_data[0]['duration']); ?>';
        updateVideoPlayer(defaultVideoUrl, defaultTitle, defaultSummary, defaultDuration);
    });

    // Add event listener to playlist items
    document.querySelectorAll('.play-video').forEach(function(element) {
        element.addEventListener('click', function() {
            var videoUrl = this.getAttribute('data-video-url');
            var title = this.getAttribute('data-title');
            var summary = this.getAttribute('data-summary');
            var duration = this.getAttribute('data-duration');
            updateVideoPlayer(videoUrl, title, summary, duration);
        });
    });
</script>