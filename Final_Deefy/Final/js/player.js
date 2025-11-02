document.addEventListener('DOMContentLoaded', () => {
    const player = document.getElementById('playlist-player');
    const progressFill = document.getElementById('progress-fill');
    const timeDisplay = document.getElementById('time-display');
    const trackListElement = document.getElementById('track-list');
    
    let prevBtn = document.getElementById('prev-btn');
    let nextBtn = document.getElementById('next-btn');
    let playBtn = document.getElementById('play-btn');
    let arrowLeft = document.getElementById('arrow-left');
    let arrowRight = document.getElementById('arrow-right');

    let currentIndex = 0;
    let isPlaying = false;
    
    let playlistOrder = Array.from(document.querySelectorAll('#track-list li')).map((li, index) => ({
        element: li,
        src: li.dataset.src,
        cover: li.dataset.cover,
        title: li.textContent.trim(),
        originalIndex: index
    }));

    function getCurrentTrack(index) {
        return playlistOrder[index];
    }

    function getCover(index) {
        return playlistOrder[index].cover || 'media/default.png';
    }

    function preloadImage(img, src) {
        return new Promise((resolve) => {
            const temp = new Image();
            temp.onload = () => {
                img.src = src;
                img.classList.add('loaded');
                resolve();
            };
            temp.onerror = () => {
                console.warn('Failed to load image:', src);
                img.src = 'media/default.png';
                img.classList.add('loaded');
                resolve();
            };
            temp.src = src;
        });
    }

    async function updateCarousel() {
        const prev = (currentIndex - 1 + playlistOrder.length) % playlistOrder.length;
        const next = (currentIndex + 1) % playlistOrder.length;

        const prevImg = document.querySelector('.carousel-img.prev');
        const currentImg = document.querySelector('.carousel-img.current');
        const nextImg = document.querySelector('.carousel-img.next');

        [prevImg, currentImg, nextImg].forEach(img => {
            img.classList.remove('loaded');
            img.classList.add('loading');
        });
        
        await Promise.all([
            preloadImage(prevImg, getCover(prev)),
            preloadImage(currentImg, getCover(currentIndex)),
            preloadImage(nextImg, getCover(next))
        ]);

        [prevImg, currentImg, nextImg].forEach(img => img.classList.remove('loading'));
    }

    async function updateTrack(index, autoPlay = false) {
        if (index < 0 || index >= playlistOrder.length) return;
        
        currentIndex = index;
        const track = getCurrentTrack(currentIndex);
        player.src = track.src;
        document.getElementById('track-title-overlay').textContent = track.title;
        
        await updateCarousel();
        
        isPlaying = false;
        updatePlayButtonText();
        
        if (autoPlay) {
            await playTrack();
        }
    }

    async function playTrack() {
        try {
            await player.play();
            isPlaying = true;
            updatePlayButtonText();
        } catch (e) {
            console.log('Play failed:', e);
            isPlaying = false;
            updatePlayButtonText();
        }
    }

    function pauseTrack() {
        player.pause();
        isPlaying = false;
        updatePlayButtonText();
    }

    function updatePlayButtonText() {
        if (playBtn) {
            playBtn.textContent = isPlaying ? '⏸' : '⏯';
        }
    }

    function nextTrack() {
        console.log('Next track - currentIndex avant:', currentIndex);
        currentIndex = (currentIndex + 1) % playlistOrder.length;
        console.log('Next track - currentIndex après:', currentIndex);
        console.log('Next track - piste:', getCurrentTrack(currentIndex));
        updateTrack(currentIndex, true);
    }

    function prevTrack() {
        console.log('Prev track - currentIndex avant:', currentIndex);
        currentIndex = (currentIndex - 1 + playlistOrder.length) % playlistOrder.length;
        console.log('Prev track - currentIndex après:', currentIndex);
        console.log('Prev track - piste:', getCurrentTrack(currentIndex));
        updateTrack(currentIndex, true);
    }

    function togglePlay() {
        if (!isPlaying) {
            playTrack();
        } else {
            pauseTrack();
        }
    }

    player.addEventListener('timeupdate', () => {
        if (player.duration && !isNaN(player.duration)) {
            const progress = (player.currentTime / player.duration) * 100;
            progressFill.style.width = progress + '%';

            const format = t => {
                const minutes = Math.floor(t / 60);
                const seconds = Math.floor(t % 60);
                return `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
            };
            
            timeDisplay.textContent = format(player.currentTime) + ' / ' + format(player.duration);
        } else {
            timeDisplay.textContent = '00:00 / 00:00';
        }
    });

    player.addEventListener('ended', () => {
        isPlaying = false;
        updatePlayButtonText();
        nextTrack();
    });
    
    player.addEventListener('play', () => {
        isPlaying = true;
        updatePlayButtonText();
    });
    
    player.addEventListener('pause', () => {
        isPlaying = false;
        updatePlayButtonText();
    });

    const progressBar = progressFill.parentElement;
    progressBar.addEventListener('click', (e) => {
        if (player.duration) {
            const rect = progressBar.getBoundingClientRect();
            const percent = (e.clientX - rect.left) / rect.width;
            player.currentTime = percent * player.duration;
        }
    });

    function resetAllEventListeners() {
        console.log('Réinitialisation de tous les écouteurs...');
        
        const currentPlayState = isPlaying;
        
        prevBtn.replaceWith(prevBtn.cloneNode(true));
        nextBtn.replaceWith(nextBtn.cloneNode(true));
        playBtn.replaceWith(playBtn.cloneNode(true));
        arrowLeft.replaceWith(arrowLeft.cloneNode(true));
        arrowRight.replaceWith(arrowRight.cloneNode(true));
        
        prevBtn = document.getElementById('prev-btn');
        nextBtn = document.getElementById('next-btn');
        playBtn = document.getElementById('play-btn');
        arrowLeft = document.getElementById('arrow-left');
        arrowRight = document.getElementById('arrow-right');
        
        prevBtn.addEventListener('click', prevTrack);
        nextBtn.addEventListener('click', nextTrack);
        playBtn.addEventListener('click', togglePlay);
        arrowLeft.addEventListener('click', prevTrack);
        arrowRight.addEventListener('click', nextTrack);
        
        isPlaying = currentPlayState;
        updatePlayButtonText();
        
        console.log('Écouteurs réinitialisés - État play:', isPlaying);
    }

    function updateTrackListEventListeners() {
        console.log('Mise à jour des écouteurs des pistes...');
        
        playlistOrder.forEach((track, index) => {
            track.element.replaceWith(track.element.cloneNode(true));
            track.element = document.querySelector(`#track-list li[data-src="${track.src}"]`);
            
            track.element.addEventListener('click', () => {
                console.log('Clic sur piste:', index, track.title);
                updateTrack(index, true);
            });
        });
        
        console.log('Écouteurs des pistes mis à jour');
    }

    resetAllEventListeners();
    updateTrackListEventListeners();

    if (window.Sortable) {
        Sortable.create(trackListElement, {
            animation: 150,
            onEnd: (evt) => {
                console.log('=== DRAG & DROP TERMINÉ ===');
                
                const newDomOrder = Array.from(document.querySelectorAll('#track-list li'));
                
                console.log('Nouvel ordre DOM:');
                newDomOrder.forEach((li, index) => {
                    console.log(`${index}: ${li.textContent.trim()} - ${li.dataset.src}`);
                });
                
                playlistOrder = newDomOrder.map(li => {
                    const existingTrack = playlistOrder.find(track => track.src === li.dataset.src);
                    if (existingTrack) {
                        return {
                            ...existingTrack,
                            element: li
                        };
                    }
                    return {
                        element: li,
                        src: li.dataset.src,
                        cover: li.dataset.cover,
                        title: li.textContent.trim(),
                        originalIndex: -1
                    };
                });
                
                console.log('NOUVEL ORDRE DE LECTURE:');
                playlistOrder.forEach((track, index) => {
                    console.log(`${index}: ${track.title} - ${track.src}`);
                });
                
                const currentSrc = player.src;
                const currentFilename = currentSrc.split('/').pop();
                
                const newIndex = playlistOrder.findIndex(track => {
                    const trackFilename = track.src.split('/').pop();
                    return trackFilename === currentFilename || track.src === currentSrc;
                });
                
                if (newIndex !== -1) {
                    currentIndex = newIndex;
                    console.log('Nouvel index actuel:', currentIndex, '- Piste:', playlistOrder[currentIndex].title);
                } else {
                    currentIndex = 0;
                    console.log('Piste actuelle non trouvée, reset à index 0');
                    player.src = playlistOrder[0].src;
                }
                
                resetAllEventListeners();
                updateTrackListEventListeners();
                
                updateCarousel();
                
                console.log('=== MISE À JOUR COMPLÈTEMENT TERMINÉE ===');
            }
        });
    }

    player.addEventListener('error', (e) => {
        console.error('Audio error:', e);
        isPlaying = false;
        updatePlayButtonText();
    });

    updateTrack(currentIndex, false).catch(console.error);
    
    console.log('=== INITIALISATION TERMINÉE ===');
    console.log('Ordre de lecture initial:');
    playlistOrder.forEach((track, index) => {
        console.log(`${index}: ${track.title} - ${track.src}`);
    });
    console.log('Index actuel:', currentIndex);
});