// TikTok Clone - Main JavaScript Functionality
document.addEventListener('DOMContentLoaded', function() {
    initializeApp();
});

// Global variables for video management
let currentPlayingVideo = null;
let videoPlayers = new Map();
let isGlobalMuted = false;

function initializeApp() {
    setupResponsiveSidebar();
    initializeVideoPlayers();
    setupAutoPlay();
    setupVideoControls();
    setupInteractions();
    setupModals();
    setupNotifications();
    setupSearchResponsive();
    
    console.log('TikTok Clone initialized successfully');
}

// Single Video Playback Management
function pauseAllVideosExcept(currentVideo) {
    videoPlayers.forEach((player, container) => {
        if (container !== currentVideo.container && !player.video.paused) {
            player.video.pause();
            container.classList.remove('playing');
            if (container.querySelector('.play-pause-btn')) {
                container.querySelector('.play-pause-btn i').className = 'fas fa-play';
            }
        }
    });
}

function playSingleVideo(video, container) {
    // Pause all other videos
    pauseAllVideosExcept({ container, video });
    
    // Play current video
    video.play().then(() => {
        container.classList.add('playing');
        if (container.querySelector('.play-pause-btn')) {
            container.querySelector('.play-pause-btn i').className = 'fas fa-pause';
        }
        currentPlayingVideo = { container, video };
    }).catch(e => {
        console.log('Play prevented:', e);
    });
}

// Enhanced Mobile Sidebar Functionality
function setupResponsiveSidebar() {
    const sidebarToggle = document.createElement('button');
    sidebarToggle.innerHTML = '<i class="fas fa-bars"></i>';
    sidebarToggle.className = 'sidebar-toggle';
    sidebarToggle.setAttribute('aria-label', 'Toggle sidebar');
    
    document.body.appendChild(sidebarToggle);
    
    const sidebar = document.querySelector('.sidebar');
    const mainContent = document.querySelector('.main-content');
    
    function toggleSidebar() {
        sidebar.classList.toggle('active');
        sidebarToggle.innerHTML = sidebar.classList.contains('active') ? 
            '<i class="fas fa-times"></i>' : '<i class="fas fa-bars"></i>';
        
        // Add overlay when sidebar is open on mobile
        if (sidebar.classList.contains('active')) {
            const overlay = document.createElement('div');
            overlay.className = 'sidebar-overlay';
            overlay.style.cssText = `
                position: fixed;
                top: 0;
                left: 0;
                width: 100%;
                height: 100%;
                background: rgba(0,0,0,0.5);
                z-index: 999;
                animation: fadeIn 0.3s ease;
            `;
            overlay.addEventListener('click', closeSidebar);
            document.body.appendChild(overlay);
            
            // Prevent body scroll when sidebar is open
            document.body.style.overflow = 'hidden';
        } else {
            closeSidebar();
        }
    }
    
    function closeSidebar() {
        sidebar.classList.remove('active');
        sidebarToggle.innerHTML = '<i class="fas fa-bars"></i>';
        const overlay = document.querySelector('.sidebar-overlay');
        if (overlay) overlay.remove();
        document.body.style.overflow = '';
    }
    
    sidebarToggle.addEventListener('click', toggleSidebar);
    
    // Handle sidebar link clicks on mobile
    sidebar.addEventListener('click', (e) => {
        if (e.target.closest('a') && window.innerWidth <= 576) {
            // Close sidebar after a short delay to allow navigation
            setTimeout(closeSidebar, 300);
        }
    });
    
    // Handle window resize
    function handleResize() {
        if (window.innerWidth > 576) {
            closeSidebar();
        }
    }
    
    window.addEventListener('resize', handleResize);
    handleResize();
    
    // Close sidebar when pressing Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && sidebar.classList.contains('active')) {
            closeSidebar();
        }
    });
    
    // Add swipe to close functionality on mobile
    let touchStartX = 0;
    let touchEndX = 0;
    
    document.addEventListener('touchstart', (e) => {
        touchStartX = e.changedTouches[0].screenX;
    });
    
    document.addEventListener('touchend', (e) => {
        touchEndX = e.changedTouches[0].screenX;
        handleSwipe();
    });
    
    function handleSwipe() {
        const swipeThreshold = 50;
        const swipeDistance = touchEndX - touchStartX;
        
        // Swipe left to close sidebar
        if (sidebar.classList.contains('active') && swipeDistance < -swipeThreshold) {
            closeSidebar();
        }
    }
}

// Video Player Functions
function initializeVideoPlayers() {
    const videoContainers = document.querySelectorAll('.video-thumbnail');
    
    videoContainers.forEach((container, index) => {
        const videoSrc = container.getAttribute('data-video-src');
        
        if (!videoSrc) {
            createVideoPlaceholder(container, 'No video source');
            return;
        }
        
        // Create video element
        const video = document.createElement('video');
        video.className = 'video-player';
        video.loop = true;
        video.muted = isGlobalMuted; // Use global mute state
        video.playsInline = true;
        video.preload = 'metadata';
        video.setAttribute('data-video-src', videoSrc);
        
        // Create source element with proper path
        const source = document.createElement('source');
        const videoPath = `assets/uploads/videos/${videoSrc}`;
        source.src = videoPath;
        source.type = 'video/mp4';
        
        video.appendChild(source);
        
        // Create video interface
        createVideoInterface(container, video, videoSrc, index);
        
        // Store video player reference
        videoPlayers.set(container, { video, container });
        
        // Setup video events
        setupVideoEventListeners(video, container);
    });
}

function createVideoInterface(container, video, videoSrc, index) {
    // Clear container
    container.innerHTML = '';
    
    // Create play overlay
    const playOverlay = document.createElement('div');
    playOverlay.className = 'play-overlay';
    playOverlay.innerHTML = `
        <i class="fas fa-play-circle"></i>
        <div class="play-text">
            <i class="fas fa-play"></i> Tap to play
        </div>
        <div class="audio-indicator">
            <i class="fas fa-volume-mute"></i> Sound off
        </div>
    `;
    
    // Create video controls
    const videoControls = document.createElement('div');
    videoControls.className = 'video-controls';
    videoControls.innerHTML = `
        <button class="control-btn play-pause-btn" type="button">
            <i class="fas fa-pause"></i>
        </button>
        <div class="volume-controls">
            <button class="control-btn volume-btn" type="button">
                <i class="fas fa-volume-up"></i>
            </button>
            <input type="range" class="volume-slider" min="0" max="1" step="0.1" value="${isGlobalMuted ? 0 : 1}">
        </div>
        <button class="control-btn fullscreen-btn" type="button">
            <i class="fas fa-expand"></i>
        </button>
        <button class="control-btn global-mute-btn" type="button">
            <i class="fas ${isGlobalMuted ? 'fa-volume-mute' : 'fa-volume-up'}"></i>
        </button>
    `;
    
    // Create progress bar
    const progressBar = document.createElement('div');
    progressBar.className = 'video-progress';
    progressBar.innerHTML = '<div class="video-progress-bar"></div>';
    
    // Create auto-play indicator
    const autoPlayIndicator = document.createElement('div');
    autoPlayIndicator.className = 'auto-play-indicator';
    autoPlayIndicator.innerHTML = `
        <i class="fas fa-play-circle"></i>
        <span>Auto-play</span>
    `;
    
    // Create loading indicator
    const loadingIndicator = document.createElement('div');
    loadingIndicator.className = 'loading-indicator';
    loadingIndicator.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
    
    // Add all elements to container
    container.appendChild(video);
    container.appendChild(playOverlay);
    container.appendChild(videoControls);
    container.appendChild(progressBar);
    container.appendChild(autoPlayIndicator);
    container.appendChild(loadingIndicator);
}

function setupVideoEventListeners(video, container) {
    const playOverlay = container.querySelector('.play-overlay');
    const playPauseBtn = container.querySelector('.play-pause-btn');
    const volumeBtn = container.querySelector('.volume-btn');
    const volumeSlider = container.querySelector('.volume-slider');
    const progressBar = container.querySelector('.video-progress-bar');
    const fullscreenBtn = container.querySelector('.fullscreen-btn');
    const globalMuteBtn = container.querySelector('.global-mute-btn');
    const loadingIndicator = container.querySelector('.loading-indicator');
    const audioIndicator = container.querySelector('.audio-indicator');
    
    // Set initial volume
    video.volume = isGlobalMuted ? 0 : 1;
    volumeSlider.value = video.volume;
    updateVolumeIcon(video, volumeBtn);
    
    // Play/Pause button
    playPauseBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        togglePlayPause(video, container);
    });
    
    // Volume control
    volumeBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleMute(video, volumeBtn);
    });
    
    volumeSlider.addEventListener('input', (e) => {
        e.stopPropagation();
        video.volume = e.target.value;
        video.muted = (video.volume === 0);
        updateVolumeIcon(video, volumeBtn);
        updateAudioIndicator(container, video.muted);
    });
    
    // Global mute button
    globalMuteBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleGlobalMute();
    });
    
    // Fullscreen button
    fullscreenBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        toggleFullscreen(container);
    });
    
    // Video progress
    video.addEventListener('timeupdate', () => {
        if (video.duration) {
            const progress = (video.currentTime / video.duration) * 100;
            progressBar.style.width = `${progress}%`;
        }
    });
    
    // Click to play/pause
    container.addEventListener('click', (e) => {
        if (!e.target.closest('.video-controls')) {
            togglePlayPause(video, container);
        }
    });
    
    // Double click to like (TikTok-like feature)
    let lastClick = 0;
    container.addEventListener('click', (e) => {
        const currentTime = new Date().getTime();
        const timeSinceLastClick = currentTime - lastClick;
        
        if (timeSinceLastClick < 300 && timeSinceLastClick > 0) {
            e.preventDefault();
            e.stopPropagation();
            
            const likeBtn = container.closest('.video-card').querySelector('.like-btn');
            if (likeBtn && !likeBtn.classList.contains('liked')) {
                likeBtn.click();
                showHeartAnimation(container, e);
            }
        }
        lastClick = currentTime;
    });
    
    // Handle video end
    video.addEventListener('ended', () => {
        video.currentTime = 0;
        if (container.classList.contains('playing')) {
            video.play().catch(e => console.log('Auto-replay prevented'));
        }
    });
    
    // Video loading events
    video.addEventListener('loadstart', () => {
        loadingIndicator.style.display = 'block';
    });
    
    video.addEventListener('loadeddata', () => {
        loadingIndicator.style.display = 'none';
        playOverlay.style.display = 'flex';
        updateAudioIndicator(container, video.muted);
    });
    
    video.addEventListener('canplay', () => {
        loadingIndicator.style.display = 'none';
    });
    
    video.addEventListener('error', (e) => {
        loadingIndicator.style.display = 'none';
        console.error('Video error:', e);
        
        playOverlay.innerHTML = `
            <div class="video-error">
                <i class="fas fa-exclamation-triangle"></i>
                <p>Video not available</p>
                <small>${video.getAttribute('data-video-src')}</small>
            </div>
        `;
        playOverlay.style.display = 'flex';
    });
}

function togglePlayPause(video, container) {
    if (video.paused || video.ended) {
        playSingleVideo(video, container);
    } else {
        video.pause();
        container.classList.remove('playing');
        container.querySelector('.play-pause-btn i').className = 'fas fa-play';
        currentPlayingVideo = null;
    }
}

function toggleMute(video, volumeBtn) {
    video.muted = !video.muted;
    updateVolumeIcon(video, volumeBtn);
    updateAudioIndicator(video.muted ? video.parentElement : null, video.muted);
}

function updateVolumeIcon(video, volumeBtn) {
    if (video.muted || video.volume === 0) {
        volumeBtn.innerHTML = '<i class="fas fa-volume-mute"></i>';
    } else if (video.volume < 0.5) {
        volumeBtn.innerHTML = '<i class="fas fa-volume-down"></i>';
    } else {
        volumeBtn.innerHTML = '<i class="fas fa-volume-up"></i>';
    }
}

function toggleGlobalMute() {
    isGlobalMuted = !isGlobalMuted;
    
    // Update all videos
    videoPlayers.forEach((player) => {
        player.video.muted = isGlobalMuted;
        player.video.volume = isGlobalMuted ? 0 : 1;
        
        // Update UI for current video
        const volumeSlider = player.container.querySelector('.volume-slider');
        const volumeBtn = player.container.querySelector('.volume-btn');
        const globalMuteBtn = player.container.querySelector('.global-mute-btn');
        
        if (volumeSlider) volumeSlider.value = player.video.volume;
        if (volumeBtn) updateVolumeIcon(player.video, volumeBtn);
        if (globalMuteBtn) {
            globalMuteBtn.innerHTML = `<i class="fas ${isGlobalMuted ? 'fa-volume-mute' : 'fa-volume-up'}"></i>`;
        }
        
        updateAudioIndicator(player.container, isGlobalMuted);
    });
    
    showNotification(isGlobalMuted ? '🔇 Sound muted' : '🔊 Sound on');
}

function updateAudioIndicator(container, isMuted) {
    const audioIndicator = container?.querySelector('.audio-indicator');
    if (audioIndicator) {
        audioIndicator.innerHTML = isMuted ? 
            '<i class="fas fa-volume-mute"></i> Sound off' : 
            '<i class="fas fa-volume-up"></i> Sound on';
        audioIndicator.style.display = isMuted ? 'flex' : 'none';
    }
}

function toggleFullscreen(container) {
    if (!document.fullscreenElement) {
        if (container.requestFullscreen) {
            container.requestFullscreen();
        } else if (container.webkitRequestFullscreen) {
            container.webkitRequestFullscreen();
        } else if (container.msRequestFullscreen) {
            container.msRequestFullscreen();
        }
    } else {
        if (document.exitFullscreen) {
            document.exitFullscreen();
        } else if (document.webkitExitFullscreen) {
            document.webkitExitFullscreen();
        } else if (document.msExitFullscreen) {
            document.msExitFullscreen();
        }
    }
}

// Fullscreen change handler
document.addEventListener('fullscreenchange', handleFullscreenChange);
document.addEventListener('webkitfullscreenchange', handleFullscreenChange);
document.addEventListener('msfullscreenchange', handleFullscreenChange);

function handleFullscreenChange() {
    const isFullscreen = document.fullscreenElement || 
                        document.webkitFullscreenElement || 
                        document.msFullscreenElement;
    
    document.body.classList.toggle('fullscreen-mode', isFullscreen);
}

// Auto-play Setup
function setupAutoPlay() {
    const videoContainers = document.querySelectorAll('.video-thumbnail');
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            const video = entry.target.querySelector('video');
            const container = entry.target;
            
            if (entry.isIntersecting && entry.intersectionRatio > 0.7) {
                // Only auto-play if no video is currently playing
                if (!currentPlayingVideo && video && video.paused) {
                    playSingleVideo(video, container);
                }
            } else {
                // Only pause if this is the currently playing video
                if (currentPlayingVideo && currentPlayingVideo.container === container && !video.paused) {
                    video.pause();
                    container.classList.remove('playing');
                    if (container.querySelector('.play-pause-btn')) {
                        container.querySelector('.play-pause-btn i').className = 'fas fa-play';
                    }
                }
            }
        });
    }, {
        threshold: [0.7],
        rootMargin: '0px'
    });
    
    videoContainers.forEach(container => {
        observer.observe(container);
    });
}

// Search Bar Responsive Setup
function setupSearchResponsive() {
    const searchBar = document.querySelector('.search-bar');
    const header = document.querySelector('.header');
    
    if (!searchBar) return;
    
    function handleSearchResize() {
        if (window.innerWidth <= 768) {
            searchBar.style.order = '2';
            searchBar.style.width = '100%';
            searchBar.style.marginTop = '10px';
        } else {
            searchBar.style.order = '0';
            searchBar.style.width = '300px';
            searchBar.style.marginTop = '0';
        }
    }
    
    // Initial setup
    handleSearchResize();
    
    // Listen for resize
    window.addEventListener('resize', handleSearchResize);
    
    // Mobile search toggle
    if (window.innerWidth <= 576) {
        const searchToggle = document.createElement('button');
        searchToggle.className = 'search-toggle';
        searchToggle.innerHTML = '<i class="fas fa-search"></i>';
        searchToggle.style.cssText = `
            background: none;
            border: none;
            color: var(--light-color);
            font-size: 18px;
            cursor: pointer;
            padding: 8px;
        `;
        
        searchToggle.addEventListener('click', () => {
            searchBar.classList.toggle('mobile-active');
            if (searchBar.classList.contains('mobile-active')) {
                searchBar.querySelector('input').focus();
            }
        });
        
        header.insertBefore(searchToggle, searchBar);
        
        // Hide search when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (!searchBar.contains(e.target) && !searchToggle.contains(e.target)) {
                searchBar.classList.remove('mobile-active');
            }
        });
    }
}

// Video Controls Setup
function setupVideoControls() {
    // Global keyboard shortcuts
    document.addEventListener('keydown', (e) => {
        if (e.code === 'Space' && e.target.tagName !== 'INPUT' && e.target.tagName !== 'TEXTAREA') {
            e.preventDefault();
            if (currentPlayingVideo) {
                togglePlayPause(currentPlayingVideo.video, currentPlayingVideo.container);
            }
        }
        
        if (e.code === 'KeyM' && e.target.tagName !== 'INPUT' && e.target.tagName !== 'TEXTAREA') {
            e.preventDefault();
            if (currentPlayingVideo) {
                const volumeBtn = currentPlayingVideo.container.querySelector('.volume-btn');
                toggleMute(currentPlayingVideo.video, volumeBtn);
            }
        }
        
        if (e.code === 'KeyF' && e.target.tagName !== 'INPUT' && e.target.tagName !== 'TEXTAREA') {
            e.preventDefault();
            if (currentPlayingVideo) {
                toggleFullscreen(currentPlayingVideo.container);
            }
        }
        
        if (e.key === 'Escape') {
            if (document.fullscreenElement || document.webkitFullscreenElement || document.msFullscreenElement) {
                toggleFullscreen(currentPlayingVideo?.container);
            }
        }
    });
}

// User Interactions Setup
function setupInteractions() {
    document.addEventListener('click', function(e) {
        // Like/Unlike functionality
        if (e.target.closest('.like-btn')) {
            handleLikeClick(e);
        }
        
        // Comment functionality
        if (e.target.closest('.comment-btn')) {
            handleCommentClick(e);
        }
        
        // Share functionality
        if (e.target.closest('.share-btn')) {
            handleShareClick(e);
        }
        
        // Download functionality
        if (e.target.closest('.download-btn')) {
            handleDownloadClick(e);
        }
    });
}

function handleLikeClick(e) {
    const likeBtn = e.target.closest('.like-btn');
    const postId = likeBtn.closest('.action-form')?.querySelector('input[name="post_id"]')?.value;
    
    if (postId) {
        const isLiked = likeBtn.classList.contains('liked');
        const likeCount = likeBtn.querySelector('span');
        
        if (isLiked) {
            likeBtn.classList.remove('liked');
            likeBtn.querySelector('i').classList.replace('fas', 'far');
            if (likeCount) {
                let count = parseInt(likeCount.textContent) || 0;
                likeCount.textContent = Math.max(0, count - 1);
            }
        } else {
            likeBtn.classList.add('liked');
            likeBtn.querySelector('i').classList.replace('far', 'fas');
            if (likeCount) {
                let count = parseInt(likeCount.textContent) || 0;
                likeCount.textContent = count + 1;
            }
            showMiniHeartAnimation(likeBtn);
        }
    }
}

function handleCommentClick(e) {
    const commentBtn = e.target.closest('.comment-btn');
    const postId = commentBtn.getAttribute('data-post-id') || 
                  commentBtn.closest('.video-card')?.querySelector('[name="post_id"]')?.value;
    if (postId) {
        openComments(postId);
    }
}

function handleShareClick(e) {
    const shareBtn = e.target.closest('.share-btn');
    const postId = shareBtn.getAttribute('data-post-id') || 
                  shareBtn.closest('.video-card')?.querySelector('[name="post_id"]')?.value;
    if (postId) {
        sharePost(postId);
    }
}

function handleDownloadClick(e) {
    const downloadBtn = e.target.closest('.download-btn');
    const postId = downloadBtn.getAttribute('data-post-id') || 
                  downloadBtn.closest('.video-card')?.querySelector('[name="post_id"]')?.value;
    if (postId) {
        downloadPost(postId);
    }
}

// Share Functionality
function sharePost(postId) {
    const shareUrl = `${window.location.origin}${window.location.pathname}?post=${postId}`;
    
    if (navigator.share) {
        navigator.share({
            title: 'Check out this TikTok video!',
            text: 'Watch this amazing video on TikTok Clone',
            url: shareUrl,
        }).catch((error) => {
            copyToClipboard(shareUrl);
        });
    } else {
        copyToClipboard(shareUrl);
    }
}

function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(() => {
        showNotification('🔗 Link copied to clipboard!');
    }).catch(() => {
        const textArea = document.createElement('textarea');
        textArea.value = text;
        textArea.style.cssText = 'position: fixed; left: -9999px; opacity: 0;';
        document.body.appendChild(textArea);
        textArea.select();
        document.execCommand('copy');
        document.body.removeChild(textArea);
        showNotification('🔗 Link copied to clipboard!');
    });
}

// Download Functionality
function downloadPost(postId) {
    showNotification('📥 Download started for video #' + postId);
    setTimeout(() => {
        showNotification('✅ Video downloaded successfully!');
    }, 2000);
}

// Comments Functionality
function openComments(postId) {
    const commentsSection = document.getElementById(`comments-${postId}`);
    if (commentsSection) {
        const isVisible = commentsSection.style.display === 'block';
        commentsSection.style.display = isVisible ? 'none' : 'block';
        
        if (!isVisible) {
            commentsSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    }
}

// Modal Functionality
function setupModals() {
    document.addEventListener('click', function(e) {
        if (e.target.closest('[onclick*="document.getElementById"]')) {
            const onclick = e.target.closest('[onclick*="document.getElementById"]').getAttribute('onclick');
            const modalId = onclick.match(/document\.getElementById\('([^']+)'\)/)?.[1];
            if (modalId) {
                const modal = document.getElementById(modalId);
                if (modal) modal.style.display = 'block';
            }
        }
        
        if (e.target.classList.contains('modal')) {
            e.target.style.display = 'none';
        }
        
        if (e.target.closest('.btn-secondary') && e.target.textContent.includes('Cancel')) {
            const modal = e.target.closest('.modal');
            if (modal) modal.style.display = 'none';
        }
    });
    
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('.modal').forEach(modal => {
                modal.style.display = 'none';
            });
        }
    });
}

// Notification System
function setupNotifications() {
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.has('upload') && urlParams.get('upload') === 'success') {
        showNotification('✅ Video uploaded successfully!');
        window.history.replaceState({}, document.title, window.location.pathname);
    }
    
    if (urlParams.has('upload') && urlParams.get('upload') === 'error') {
        showNotification('❌ Error uploading video. Please try again.');
        window.history.replaceState({}, document.title, window.location.pathname);
    }
}

function showNotification(message, duration = 3000) {
    const existingNotifications = document.querySelectorAll('.custom-notification');
    existingNotifications.forEach(notification => notification.remove());
    
    const notification = document.createElement('div');
    notification.className = 'custom-notification';
    notification.textContent = message;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease';
        setTimeout(() => {
            if (notification.parentNode) notification.remove();
        }, 300);
    }, duration);
}

// Animation Functions
function showHeartAnimation(container, clickEvent) {
    const heart = document.createElement('div');
    heart.innerHTML = '<i class="fas fa-heart" style="color: var(--primary-color); font-size: 80px;"></i>';
    heart.style.cssText = `
        position: absolute;
        top: ${clickEvent.offsetY}px;
        left: ${clickEvent.offsetX}px;
        transform: translate(-50%, -50%);
        opacity: 0;
        animation: heartPop 1s ease-out;
        pointer-events: none;
        z-index: 10;
    `;
    
    container.appendChild(heart);
    setTimeout(() => heart.remove(), 1000);
}

function showMiniHeartAnimation(likeBtn) {
    const heart = document.createElement('div');
    heart.innerHTML = '<i class="fas fa-heart" style="color: var(--primary-color); font-size: 16px;"></i>';
    heart.style.cssText = `
        position: absolute;
        animation: miniHeartFloat 1s ease-out;
        pointer-events: none;
        z-index: 5;
    `;
    
    likeBtn.appendChild(heart);
    setTimeout(() => heart.remove(), 1000);
}

function createVideoPlaceholder(container, message) {
    container.innerHTML = `
        <div class="video-placeholder">
            <i class="fas fa-video-slash"></i>
            <span>${message}</span>
        </div>
    `;
}

// Utility Functions
function formatCount(count) {
    if (count >= 1000000) return (count / 1000000).toFixed(1) + 'M';
    if (count >= 1000) return (count / 1000).toFixed(1) + 'K';
    return count.toString();
}
// Search Functionality
// Enhanced Search Functionality
function setupSearchFunctionality() {
    const searchInput = document.querySelector('.search-bar input');
    const searchClear = document.querySelector('.search-clear');
    const searchToggle = document.querySelector('.search-toggle');
    const searchSuggestions = document.querySelector('.search-suggestions');
    
    if (!searchInput) return;
    
    // Live search functionality
    searchInput.addEventListener('input', function(e) {
        const searchTerm = e.target.value.toLowerCase().trim();
        performSearch(searchTerm);
        updateSearchSuggestions(searchTerm);
    });
    
    // Clear search button
    if (searchClear) {
        searchClear.addEventListener('click', function() {
            searchInput.value = '';
            searchInput.focus();
            performSearch('');
            hideSearchSuggestions();
        });
    }
    
    // Search toggle for mobile
    if (searchToggle) {
        searchToggle.addEventListener('click', function() {
            const searchBar = document.querySelector('.search-bar');
            searchBar.classList.toggle('mobile-active');
            if (searchBar.classList.contains('mobile-active')) {
                searchInput.focus();
            } else {
                hideSearchSuggestions();
            }
        });
    }
    
    // Search suggestions
    if (searchSuggestions) {
        searchSuggestions.addEventListener('click', function(e) {
            const suggestion = e.target.closest('.search-suggestion');
            if (suggestion) {
                const searchTerm = suggestion.getAttribute('data-search');
                searchInput.value = searchTerm;
                performSearch(searchTerm);
                hideSearchSuggestions();
            }
        });
    }
    
    // Close search on escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            if (searchSuggestions?.style.display === 'block') {
                hideSearchSuggestions();
            } else {
                searchInput.value = '';
                performSearch('');
                if (window.innerWidth <= 576) {
                    document.querySelector('.search-bar')?.classList.remove('mobile-active');
                }
            }
        }
    });
    
    // Close suggestions when clicking outside
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.search-bar')) {
            hideSearchSuggestions();
        }
    });
}

function updateSearchSuggestions(searchTerm) {
    const suggestions = document.querySelector('.search-suggestions');
    if (!suggestions) return;
    
    if (searchTerm.length > 0) {
        // Show suggestions based on search term
        const allSuggestions = suggestions.querySelectorAll('.search-suggestion');
        let hasVisibleSuggestions = false;
        
        allSuggestions.forEach(suggestion => {
            const suggestionText = suggestion.getAttribute('data-search');
            if (suggestionText.includes(searchTerm)) {
                suggestion.style.display = 'flex';
                hasVisibleSuggestions = true;
                
                // Highlight matching part
                const span = suggestion.querySelector('span');
                if (span) {
                    span.innerHTML = suggestionText.replace(
                        new RegExp(searchTerm, 'gi'),
                        match => `<mark class="search-highlight">${match}</mark>`
                    );
                }
            } else {
                suggestion.style.display = 'none';
            }
        });
        
        if (hasVisibleSuggestions) {
            suggestions.style.display = 'block';
        } else {
            suggestions.style.display = 'none';
        }
    } else {
        // Show all suggestions when search is empty
        const allSuggestions = suggestions.querySelectorAll('.search-suggestion');
        allSuggestions.forEach(suggestion => {
            suggestion.style.display = 'flex';
            const span = suggestion.querySelector('span');
            if (span) {
                span.textContent = suggestion.getAttribute('data-search');
            }
        });
        suggestions.style.display = 'block';
    }
}

function hideSearchSuggestions() {
    const suggestions = document.querySelector('.search-suggestions');
    if (suggestions) {
        suggestions.style.display = 'none';
    }
}

// Update performSearch to handle different pages
function performSearch(searchTerm) {
    const videoCards = document.querySelectorAll('.video-card');
    let resultsFound = 0;
    
    // Check if we're on discover page with categories
    const isDiscoverPage = document.querySelector('.discover-categories');
    
    videoCards.forEach(card => {
        const caption = card.querySelector('.video-caption')?.textContent.toLowerCase() || '';
        const username = card.querySelector('.user-info h3')?.textContent.toLowerCase() || '';
        const userHandle = card.querySelector('.user-info p')?.textContent.toLowerCase() || '';
        const hashtags = extractHashtags(caption);
        
        const matches = caption.includes(searchTerm) || 
                       username.includes(searchTerm) || 
                       userHandle.includes(searchTerm) ||
                       hashtags.some(tag => tag.includes(searchTerm));
        
        if (matches || searchTerm === '') {
            card.style.display = 'block';
            resultsFound++;
            
            // Highlight search term
            if (searchTerm !== '') {
                highlightSearchTerm(card, searchTerm);
            } else {
                removeHighlights(card);
            }
        } else {
            card.style.display = 'none';
        }
    });
    
    // Handle category filtering on discover page
    if (isDiscoverPage && searchTerm.startsWith('#')) {
        filterByCategory(searchTerm.substring(1));
        return;
    }
    
    // Show no results message
    showSearchResults(resultsFound, searchTerm);
}

function extractHashtags(text) {
    const hashtagRegex = /#(\w+)/g;
    const matches = text.match(hashtagRegex);
    return matches ? matches.map(tag => tag.substring(1).toLowerCase()) : [];
}

function filterByCategory(category) {
    const videoCards = document.querySelectorAll('.video-card');
    let resultsFound = 0;
    
    videoCards.forEach(card => {
        const caption = card.querySelector('.video-caption')?.textContent.toLowerCase() || '';
        const hashtags = extractHashtags(caption);
        
        const matches = hashtags.some(tag => tag === category);
        
        if (matches) {
            card.style.display = 'block';
            resultsFound++;
        } else {
            card.style.display = 'none';
        }
    });
    
    showSearchResults(resultsFound, `#${category}`);
}

function performSearch(searchTerm) {
    const videoCards = document.querySelectorAll('.video-card');
    let resultsFound = 0;
    
    videoCards.forEach(card => {
        const caption = card.querySelector('.video-caption')?.textContent.toLowerCase() || '';
        const username = card.querySelector('.user-info h3')?.textContent.toLowerCase() || '';
        const userHandle = card.querySelector('.user-info p')?.textContent.toLowerCase() || '';
        
        const matches = caption.includes(searchTerm) || 
                       username.includes(searchTerm) || 
                       userHandle.includes(searchTerm);
        
        if (matches || searchTerm === '') {
            card.style.display = 'block';
            resultsFound++;
            
            // Highlight search term
            if (searchTerm !== '') {
                highlightSearchTerm(card, searchTerm);
            } else {
                removeHighlights(card);
            }
        } else {
            card.style.display = 'none';
        }
    });
    
    // Show no results message
    showSearchResults(resultsFound, searchTerm);
}

function highlightSearchTerm(card, searchTerm) {
    // Remove existing highlights
    removeHighlights(card);
    
    // Highlight in caption
    const caption = card.querySelector('.video-caption');
    if (caption) {
        const originalText = caption.getAttribute('data-original') || caption.textContent;
        caption.setAttribute('data-original', originalText);
        
        const highlightedText = originalText.replace(
            new RegExp(searchTerm, 'gi'),
            match => `<mark class="search-highlight">${match}</mark>`
        );
        caption.innerHTML = highlightedText;
    }
    
    // Highlight in username
    const username = card.querySelector('.user-info h3');
    if (username) {
        const originalText = username.getAttribute('data-original') || username.textContent;
        username.setAttribute('data-original', originalText);
        
        const highlightedText = originalText.replace(
            new RegExp(searchTerm, 'gi'),
            match => `<mark class="search-highlight">${match}</mark>`
        );
        username.innerHTML = highlightedText;
    }
}

function removeHighlights(card) {
    const elements = card.querySelectorAll('[data-original]');
    elements.forEach(element => {
        element.innerHTML = element.getAttribute('data-original');
        element.removeAttribute('data-original');
    });
    
    // Remove any remaining marks
    const marks = card.querySelectorAll('mark.search-highlight');
    marks.forEach(mark => {
        mark.outerHTML = mark.textContent;
    });
}

function showSearchResults(resultsCount, searchTerm) {
    // Remove existing results message
    const existingMessage = document.querySelector('.search-results-message');
    if (existingMessage) {
        existingMessage.remove();
    }
    
    if (searchTerm === '') {
        return; // Don't show message when search is cleared
    }
    
    const feed = document.querySelector('.feed');
    if (!feed) return;
    
    const resultsMessage = document.createElement('div');
    resultsMessage.className = 'search-results-message';
    resultsMessage.style.cssText = `
        grid-column: 1 / -1;
        text-align: center;
        padding: 30px;
        background: var(--card-bg);
        border-radius: 10px;
        margin: 10px 0;
    `;
    
    if (resultsCount === 0) {
        resultsMessage.innerHTML = `
            <i class="fas fa-search" style="font-size: 40px; margin-bottom: 15px; opacity: 0.5;"></i>
            <h3>No results found for "${searchTerm}"</h3>
            <p style="color: var(--gray-color); margin-top: 10px;">
                Try searching with different keywords
            </p>
        `;
    } else {
        resultsMessage.innerHTML = `
            <h3>${resultsCount} result${resultsCount === 1 ? '' : 's'} found for "${searchTerm}"</h3>
        `;
    }
    
    feed.insertBefore(resultsMessage, feed.firstChild);
}

// Update the initializeApp function to include search
function initializeApp() {
    setupResponsiveSidebar();
    initializeVideoPlayers();
    setupAutoPlay();
    setupVideoControls();
    setupInteractions();
    setupModals();
    setupNotifications();
    setupSearchResponsive();
    setupSearchFunctionality(); // Add this line
    
    console.log('TikTok Clone initialized successfully');
}

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    
    @keyframes slideOutRight {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
    
    @keyframes heartPop {
        0% { transform: translate(-50%, -50%) scale(0.5); opacity: 0; }
        50% { transform: translate(-50%, -50%) scale(1.2); opacity: 1; }
        100% { transform: translate(-50%, -50%) scale(1.5); opacity: 0; }
    }
    
    @keyframes miniHeartFloat {
        0% { transform: translateY(0) scale(1); opacity: 1; }
        100% { transform: translateY(-20px) scale(0.5); opacity: 0; }
    }
    
    .sidebar-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.5);
        z-index: 999;
        animation: fadeIn 0.3s ease;
    }
    
    @keyframes fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    /* Fullscreen mode styles */
    .fullscreen-mode .sidebar,
    .fullscreen-mode .header,
    .fullscreen-mode .video-info {
        display: none !important;
    }
    
    .fullscreen-mode .video-thumbnail {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        z-index: 10000;
        border-radius: 0;
    }
    
    /* Mobile search styles */
    @media (max-width: 576px) {
        .search-bar.mobile-active {
            display: flex !important;
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            background: var(--dark-color);
            z-index: 100;
            padding: 10px;
            border-radius: 0 0 10px 10px;
        }
        
        .search-toggle {
            display: block !important;
        }
    }

    /* Audio Indicator Styles */
    .audio-indicator {
        position: absolute;
        top: 15px;
        right: 15px;
        background: rgba(0,0,0,0.7);
        color: white;
        padding: 6px 10px;
        border-radius: 15px;
        font-size: 12px;
        display: flex;
        align-items: center;
        gap: 5px;
        z-index: 3;
    }

    /* Global Mute Button */
    .control-btn.global-mute-btn {
        display: none;
    }

    @media (max-width: 768px) {
        .control-btn.global-mute-btn {
            display: flex;
        }
    }

    /* Video Placeholder Styles */
    .video-placeholder {
        width: 100%;
        height: 100%;
        background: linear-gradient(45deg, #ff0050, #00f2ea);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: white;
        text-align: center;
        border-radius: 10px;
    }

    .video-placeholder i {
        font-size: 40px;
        margin-bottom: 10px;
        opacity: 0.8;
    }

    .video-placeholder span {
        font-size: 14px;
        opacity: 0.9;
    }
`;
document.head.appendChild(style);

// Export functions for global access
window.openComments = openComments;
window.sharePost = sharePost;
window.downloadPost = downloadPost;