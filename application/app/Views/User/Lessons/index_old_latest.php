<style>
      #playlist {
        padding: 20px;
        overflow-y: auto;
        background-color: #ffffff;
        border-right: 1px solid #ccc;
    }
    
    @media screen and (min-width: 750px) {
        #playlist {
            height: 70vh;
        }
    }
    
    #playlist ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }
    
    #playlist li {
        padding: 10px;
        cursor: pointer;
        border-bottom: 1px solid #ddd;
        display: flex;
        align-items: center;
        justify-content: space-between;
    }
    
    #playlist li span.lesson-count {
        font-weight: bold;
        color: #000;
        margin-right: 10px; /* Spacing between count and text */
    }
    
    #playlist li.active, 
    #playlist li:hover {
        background-color: rgba(255, 0, 0, 0.1); /* Subtle red color for hover/active state */
        color: #000;
    }
    
    #playlist li i {
        margin-left: 10px; /* Space between text and icon on the right */
        color: #888; /* Icon color */
    }
    
    #video-container {
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 20px;
        
    }
    
    .iframe-container {
        position: relative;
        overflow: hidden;
        width: 100%;
        padding-top: 56.25%;
    }
    
    .iframe-container iframe {
        position: absolute;
        top: 0;
        left: 0;
        bottom: 0;
        right: 0;
        width: 100%;
        height: 100%;
        max-height: 500px;
    }
    
    @media screen and (max-width: 750px) {
        #video-container {
            width: 100%;
        }
    
        .iframe-container {
            padding-bottom: 56.25%;
        }
    }
    
    /* Custom scrollbar styles */
    #playlist::-webkit-scrollbar {
        width: 5px; /* Width of the scrollbar */
    }
    
    #playlist::-webkit-scrollbar-track {
        background: #f1f1f1; /* Background of the track */
    }
    
    #playlist::-webkit-scrollbar-thumb {
        background: #888; /* Color of the scrollbar thumb */
        border-radius: 4px; /* Rounded corners for the thumb */
    }
    
    #playlist::-webkit-scrollbar-thumb:hover {
        background: #555; /* Darker color on hover */
    }

    </style>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-8">
            <div class="iframe-container">
                <iframe id="videoPlayer" src="<?= esc($video_data[0]['video_url']) ?>" frameborder="0" allow="autoplay; fullscreen" allowfullscreen></iframe>
            </div>
            <div class="d-flex align-items-center justify-content-between">
                <div class="w-100 row">
                    <div class="col-xl-8 col-sm-12">
                        <h4 id="lesson-title" class="mb-1"><?= esc($video_data[0]['title']) ?></h4>
                        <p id="lesson-summary"><?= esc($video_data[0]['summary']) ?></p>
                        <p id="lesson-duration"><?= esc($video_data[0]['duration']) ?></p>
                    </div>
                    <div class="d-flex align-items-center justify-content-between col-xl-4  col-sm-12">
                        <div class="course-item">
                            <a href="<?= base_url('app/materials/index/' . $lesson_id) ?>" target="_blank">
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
                            <a id="whatsapp-link" href="#" target="_blank">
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
        <div class="col-md-4">
            <div>
                <h2 class="bg-white m-0 py-2 px-4">Playlist</h2>
                <ul id="playlist">
                    <?php foreach ($video_data as $key => $video): ?>
                        <li data-video-url="<?= esc($video['video_url']) ?>"
                            data-title="<?= esc($video['title']) ?>"
                            data-summary="<?= esc($video['summary']) ?>"
                            data-duration="<?= esc($video['duration']) ?>"
                            data-video-type="<?= esc($video['video_type']) ?>"
                            class="<?= $key === 0 ? 'active' : '' ?>">
                            <span class="lesson-count text-muted fs-2"><?= $key + 1 ?></span> <!-- Lesson count on the left -->
                            <div class="w-75"><?= esc($video['title']) ?> <br> <?= esc($video['duration']) ?></div>
                            <i class="ri-play-circle-fill fs-1 text-danger"></i> <!-- Icon on the right -->
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>

    <script src="https://player.vimeo.com/api/player.js"></script>
    <script>
        // Initialize the playlist
        const playlistItems = document.querySelectorAll('#playlist li');
        const videoPlayer = document.getElementById('videoPlayer');

        // Elements to update with video details
        const lessonTitle = document.getElementById('lesson-title');
        const lessonSummary = document.getElementById('lesson-summary');
        const lessonDuration = document.getElementById('lesson-duration');
        
        // Set your WhatsApp number here (including country code, no spaces or special characters)
        const whatsappNumber = '<?= $dout_number ?>'; 
        
        // Function to encode the message and generate the WhatsApp link
        function generateWhatsAppLink(lessonTitle) {
            const message = `I have a doubt in : ${lessonTitle}`;
            return `https://wa.me/${whatsappNumber}?text=${encodeURIComponent(message)}`;
        }
        
        // Get the WhatsApp link element
        const whatsappLink = document.getElementById('whatsapp-link');
        
        // Function to update the WhatsApp link with the current lesson title
        function updateWhatsAppLink(lessonTitle) {
            whatsappLink.href = generateWhatsAppLink(lessonTitle);
        }
        
        // Initial setup with the first video title
        updateWhatsAppLink(lessonTitle.textContent);

        playlistItems.forEach(item => {
            item.addEventListener('click', function() {
                // Remove 'active' class from all items
                playlistItems.forEach(i => i.classList.remove('active'));
                
                // Add 'active' class to the clicked item
                this.classList.add('active');
                
                // Change the video in the iframe
                const videoUrl = this.getAttribute('data-video-url');
                const videoType = this.getAttribute('data-video-type');
                
                if (videoType === 'vimeo') {
                    // Ensure Vimeo URL format is correct
                    const videoId = videoUrl.split('/').pop();
                    videoPlayer.src = `https://player.vimeo.com/video/${videoId}?autoplay=1`; // Vimeo embed URL
                } else if (videoType === 'youtube') {
                    // Extract YouTube video ID and construct embed URL
                    const videoId = videoUrl.split('/').pop(); // Extract video ID
                    videoPlayer.src = `https://www.youtube.com/embed/${videoId}?autoplay=1`; // YouTube embed URL
                }

                // Update video details
                lessonTitle.textContent = this.getAttribute('data-title');
                lessonSummary.textContent = this.getAttribute('data-summary');
                lessonDuration.textContent = this.getAttribute('data-duration');
                
                const currentLessonTitle = this.getAttribute('data-title');
                updateWhatsAppLink(currentLessonTitle);
            });
        });

        // Set initial video
        if (playlistItems.length > 0) {
            playlistItems[0].click();
        }
    </script>
</div>

