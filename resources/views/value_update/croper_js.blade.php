<script>
    $(document).ready(function () {
        let cropper, currentInput, currentPreview, targetWidth, targetHeight;

        // General file input handler
        $('input[type="file"][data-size][data-ratio]').on('change', function (e) {
            currentInput = e.target;
            const files = currentInput.files;

            if (!files || !files.length) return;
            const file = files[0];

            if (!file.type.startsWith('image/')) {
                alert('Please select an image file.');
                return;
            }

            // Get target preview image by input ID
            const inputId = currentInput.id; // e.g., "popup_image_baseImage"
            const previewId = inputId.replace('_baseImage', ''); // e.g., "popup_image"
            currentPreview = document.getElementById('preview_' + previewId);

            // Parse size and ratio
            const [w, h] = currentInput.dataset.size.split('x').map(Number);
            [targetWidth, targetHeight] = [w, h];
            const [rw, rh] = currentInput.dataset.ratio.split('/').map(Number);
            const aspectRatio = rw / rh;

            // Read image
            const reader = new FileReader();
            reader.onload = function (event) {
                const modal = new bootstrap.Modal(document.getElementById('imageCropModal'));
                modal.show();

                // Update modal title dynamically
                document.getElementById('imageCropModalLabel').textContent =
                    `Crop ${previewId.replace('_', ' ').toUpperCase()} Image`;

                const imageToCrop = document.getElementById('imageToCrop');
                imageToCrop.src = event.target.result;

                document.getElementById('imageCropModal').addEventListener('shown.bs.modal', function () {
                    if (cropper) cropper.destroy();
                    cropper = new Cropper(imageToCrop, {
                        aspectRatio: aspectRatio,
                        viewMode: 2,
                        autoCropArea: 1,
                        responsive: true
                    });
                }, { once: true });
            };
            reader.readAsDataURL(file);
        });

        // Crop button logic
        document.getElementById('cropImageBtn').addEventListener('click', function () {
            if (!cropper) return;

            // Get cropped canvas (no background fill here)
            const canvas = cropper.getCroppedCanvas({
                width: targetWidth,
                height: targetHeight
            });

            const originalFile = currentInput.files[0];
            const ext = originalFile.name.split('.').pop().toLowerCase();
            const isPng = ext === 'png';
            const mimeType = isPng ? 'image/png' : 'image/jpeg';

            // If JPG, we’ll draw white background (optional)
            let finalCanvas = canvas;
            if (!isPng) {
                const tempCanvas = document.createElement('canvas');
                tempCanvas.width = targetWidth;
                tempCanvas.height = targetHeight;
                const ctx = tempCanvas.getContext('2d');
                ctx.fillStyle = '#fff';
                ctx.fillRect(0, 0, targetWidth, targetHeight);
                ctx.drawImage(canvas, 0, 0);
                finalCanvas = tempCanvas;
            }

            finalCanvas.toBlob(blob => {
                const fileName = `cropped_${Date.now()}.${ext}`;
                const file = new File([blob], fileName, { type: mimeType });
                const dt = new DataTransfer();
                dt.items.add(file);
                currentInput.files = dt.files;

                currentPreview.src = URL.createObjectURL(blob);

                const modal = bootstrap.Modal.getInstance(document.getElementById('imageCropModal'));
                modal.hide();

                // Cleanup
                URL.revokeObjectURL(blob);
            }, mimeType, 0.95);
        });

        // Destroy cropper when modal closed
        document.getElementById('imageCropModal').addEventListener('hidden.bs.modal', function () {
            if (cropper) {
                cropper.destroy();
                cropper = null;
            }
        });
    });
</script>
