(function () {
    'use strict';

    function toggleDriverProfileTab(forceProfile) {
        const profilePanel = document.getElementById('driverProfileSectionTab');
        const jobsPanel = document.getElementById('driverJobsSection');
        if (!profilePanel || !jobsPanel) return;

        const isHidden = profilePanel.style.display === 'none' || profilePanel.style.display === '';
        const showProfile = forceProfile !== undefined ? forceProfile : isHidden;

        if (showProfile) {
            profilePanel.style.display = 'flex';
            jobsPanel.style.display = 'none';
            window.history.replaceState({}, '', '?tab=profile');
        } else {
            profilePanel.style.display = 'none';
            jobsPanel.style.display = 'flex';
            window.history.replaceState({}, '', window.location.pathname);
        }
    }

    function resetCameraControls(shutterBtn, submitBtn, message) {
        if (shutterBtn) {
            shutterBtn.textContent = message || 'Take Delivery Proof Photo';
            shutterBtn.style.opacity = '1';
            shutterBtn.style.background = '#2563eb';
        }
        if (submitBtn) {
            submitBtn.setAttribute('disabled', 'disabled');
        }
    }

    function processAndCompressRiderPhoto(fileInput, jobId) {
        const files = fileInput.files;
        if (!files || files.length === 0) return;
        const file = files[0];

        const shutterBtn = document.getElementById('shutterTriggerBtn_' + jobId);
        const submitBtn = document.getElementById('finalFulfillmentSubmitBtn_' + jobId);
        const previewCard = document.getElementById('proofPhotoPreviewCard_' + jobId);
        const previewImg = document.getElementById('previewImageImageFrame_' + jobId);
        const statsLabel = document.getElementById('compressionStatsLabel_' + jobId);
        const hiddenInput = document.getElementById('compressedPhotoDataValue_' + jobId);

        if (shutterBtn) {
            shutterBtn.textContent = 'Processing Photo...';
            shutterBtn.style.opacity = '0.7';
        }

        const reader = new FileReader();

        reader.onerror = function () {
            window.alert('Unable to read the selected image file. Please choose another photo.');
            resetCameraControls(shutterBtn, submitBtn, 'Take Delivery Proof Photo');
        };

        reader.onload = function (event) {
            const img = new Image();

            img.onerror = function () {
                window.alert('The selected file is not a supported image. Please capture or choose a valid photo.');
                resetCameraControls(shutterBtn, submitBtn, 'Take Delivery Proof Photo');
            };

            img.onload = function () {
                const maxWidth = 1000;
                let width = img.width;
                let height = img.height;

                if (width > maxWidth) {
                    height = Math.round((height * maxWidth) / width);
                    width = maxWidth;
                }

                const canvas = document.createElement('canvas');
                canvas.width = width;
                canvas.height = height;

                const ctx = canvas.getContext('2d');
                if (!ctx) {
                    resetCameraControls(shutterBtn, submitBtn, 'Take Delivery Proof Photo');
                    return;
                }

                ctx.drawImage(img, 0, 0, width, height);
                const compressedBase64 = canvas.toDataURL('image/jpeg', 0.7);
                const initialKB = Math.round(file.size / 1024);
                const finalKB = Math.round((compressedBase64.length * 3) / 4 / 1024);

                if (hiddenInput) hiddenInput.value = compressedBase64;
                if (previewImg) previewImg.src = compressedBase64;
                if (previewCard) previewCard.style.display = 'block';
                if (statsLabel) statsLabel.textContent = `Compressed: ${initialKB}KB -> ${finalKB}KB`;

                if (shutterBtn) {
                    shutterBtn.textContent = 'Retake Photo Proof';
                    shutterBtn.style.opacity = '1';
                    shutterBtn.style.background = '#475569';
                }

                if (submitBtn) {
                    submitBtn.removeAttribute('disabled');
                }
            };

            img.src = event.target.result;
        };

        reader.readAsDataURL(file);
    }

    document.addEventListener('DOMContentLoaded', () => {
        const params = new URLSearchParams(window.location.search);
        if (params.get('tab') === 'profile') {
            toggleDriverProfileTab(true);
        }

        if (window.IlaAnjuUI) {
            if (typeof window.IlaAnjuUI.initFlashAutoDismiss === 'function') {
                window.IlaAnjuUI.initFlashAutoDismiss();
            }
            if (typeof window.IlaAnjuUI.initFormLoadingGuards === 'function') {
                window.IlaAnjuUI.initFormLoadingGuards();
            }
        }
    });

    Object.assign(window, {
        toggleDriverProfileTab,
        processAndCompressRiderPhoto,
    });
})();
