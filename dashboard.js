document.addEventListener('DOMContentLoaded', function () {
    const cameraContainer = document.querySelector('.dashboard-camera-container');
    const cameraCountSelect = document.getElementById('cameraCount');
    const fullscreenContainer = document.getElementById('fullscreenContainer');
    const fullscreenVideo = document.getElementById('fullscreenVideo');
    const closeFullscreen = document.getElementById('closeFullscreen');
    const modifyGreenhouseButton = document.querySelector('.modify-greenhouse-btn');
    
    const logoutButton = document.getElementById('logoutButton');
    if (logoutButton) {
        logoutButton.addEventListener('click', function () {
            alert('Has cerrado sesión.');
            document.cookie = "authToken=; expires=Thu, 01 Jan 1970 00:00:00 UTC; path=/;";
            window.location.href = '/';
        });
    }

    function createCameras(count) {
        cameraContainer.innerHTML = ''; // Limpiar cámaras anteriores
        cameraContainer.classList.remove('four-cameras', 'eight-cameras', 'sixteen-cameras');

        // Añadir clases para ajustar el diseño de la cuadrícula
        if (count === 4) {
            cameraContainer.classList.add('four-cameras');
        } else if (count === 8) {
            cameraContainer.classList.add('eight-cameras');
        } else if (count === 16) {
            cameraContainer.classList.add('sixteen-cameras');
        }

        for (let i = 0; i < count; i++) {
            const cameraItem = document.createElement('div');
            cameraItem.classList.add('camera-item');

            const video = document.createElement('video');
            video.src = `videos/camera${i + 1}.mp4`; // Asigna un video único para cada cámara
            video.autoplay = true;
            video.loop = true;
            video.muted = true;

            video.addEventListener('click', function () {
                fullscreenVideo.src = video.src;
                fullscreenVideo.play();
                fullscreenContainer.classList.remove('hidden');
            });

            const overlay = document.createElement('div');
            overlay.classList.add('camera-overlay');
            overlay.textContent = `Cámara ${i + 1}`;

            cameraItem.appendChild(video);
            cameraItem.appendChild(overlay);
            cameraContainer.appendChild(cameraItem);
        }
    }

    closeFullscreen.addEventListener('click', function () {
        fullscreenContainer.classList.add('hidden');
        fullscreenVideo.src = ''; // Limpia la fuente del video
    });

    if (cameraCountSelect) {
        cameraCountSelect.addEventListener('change', function (e) {
            createCameras(parseInt(e.target.value));
        });
    }

    if (modifyGreenhouseButton) {
        modifyGreenhouseButton.addEventListener('click', function (e) {
            e.preventDefault();
            alert('Funcionalidad para modificar el invernadero aún no implementada.');
        });
    }
});
