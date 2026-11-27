@props([
    'name',
    'label' => 'Image',
    'imageUrl' => null,
    'width' => 470,
    'height' => 440,
    'hint' => 'JPG, PNG, JPEG or WEBP. Maximum size 2MB. Leave empty to keep the current image.',
])

@pushOnce('page-styles', 'image-cropper-styles')
    <style>
        .crop-stage {
            position: relative;
            height: 300px;
            overflow: hidden;
            background: #f3f7ff;
            border: 1px solid #e4e6fc;
            border-radius: 4px;
            cursor: grab;
            touch-action: none;
        }

        .crop-stage.is-dragging {
            cursor: grabbing;
        }

        .crop-image {
            position: absolute;
            max-width: none;
            user-select: none;
            pointer-events: none;
            -webkit-user-drag: none;
        }

        .crop-frame {
            position: absolute;
            border: 2px solid #6777ef;
            box-shadow: 0 0 0 9999px rgba(0, 0, 0, .45);
            pointer-events: none;
        }

        .crop-preview {
            display: block;
            max-width: 100%;
            max-height: 240px;
            height: auto;
            border: 1px solid #e4e6fc;
            border-radius: 4px;
            background: #fff;
        }
    </style>
@endpushOnce

<div class="image-cropper" data-image-cropper data-input-name="{{ $name }}"
    data-default-width="{{ $width }}" data-default-height="{{ $height }}">
    <label for="{{ $name }}">{{ $label }}</label>

    @if ($imageUrl)
        <div class="mb-3">
            <img alt="{{ $label }}" src="{{ $imageUrl }}" class="img-thumbnail" width="120">
        </div>
    @else
        <div class="text-muted mb-3">No image uploaded.</div>
    @endif

    <div class="custom-file">
        <input id="{{ $name }}" name="{{ $name }}" type="file"
            class="custom-file-input @error($name) is-invalid @enderror"
            accept="image/jpeg,image/png,image/webp">
        <label class="custom-file-label" for="{{ $name }}">Choose File</label>
    </div>

    @error($name)
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @else
        <div class="form-text text-muted">{{ $hint }}</div>
    @enderror

    <div class="row mt-3">
        <div class="col-6 col-md-3">
            <label>Crop width</label>
            <input type="number" class="form-control crop-width" value="{{ $width }}" min="1" max="4000">
        </div>
        <div class="col-6 col-md-3">
            <label>Crop height</label>
            <input type="number" class="form-control crop-height" value="{{ $height }}" min="1" max="4000">
        </div>
        <div class="col-12 col-md-6">
            <label>Zoom</label>
            <input type="range" class="form-control-range crop-zoom" min="1" max="3" step="0.05" value="1">
        </div>
    </div>

    <div class="crop-stage mt-2 d-none">
        <img class="crop-image" alt="Crop area">
        <div class="crop-frame"></div>
    </div>

    <div class="mt-2">
        <button type="button" class="btn btn-sm btn-primary crop-apply d-none">Apply crop</button>
        <span class="crop-status text-muted small ml-2"></span>
    </div>

    <div class="crop-preview-wrap mt-3 d-none">
        <label>Crop preview</label>
        <canvas class="crop-preview"></canvas>
    </div>
</div>

@pushOnce('page-scripts', 'image-cropper-scripts')
    <script>
        document.querySelectorAll('[data-image-cropper]').forEach(function (root) {
            const input = document.getElementById(root.dataset.inputName);
            const widthInput = root.querySelector('.crop-width');
            const heightInput = root.querySelector('.crop-height');
            const zoomInput = root.querySelector('.crop-zoom');
            const stage = root.querySelector('.crop-stage');
            const image = root.querySelector('.crop-image');
            const frame = root.querySelector('.crop-frame');
            const applyButton = root.querySelector('.crop-apply');
            const status = root.querySelector('.crop-status');
            const previewWrap = root.querySelector('.crop-preview-wrap');
            const preview = root.querySelector('.crop-preview');
            const form = root.closest('form');

            let source = null;
            let originalFile = null;
            let position = null;
            let zoom = 1;
            let drag = null;

            function selectedFile() {
                return originalFile || (input.files && input.files[0] ? input.files[0] : null);
            }

            function targetSize() {
                const width = Math.min(Math.max(parseInt(widthInput.value, 10) || 1, 1), 4000);
                const height = Math.min(Math.max(parseInt(heightInput.value, 10) || 1, 1), 4000);

                return { width: width, height: height };
            }

            function geometry() {
                if (!source) {
                    return null;
                }

                const size = targetSize();
                const ratio = size.width / size.height;
                const stageWidth = stage.clientWidth || 300;
                const stageHeight = 300;
                const padding = 16;

                let frameWidth;
                let frameHeight;

                if (stageWidth / stageHeight > ratio) {
                    frameHeight = stageHeight - padding;
                    frameWidth = frameHeight * ratio;
                } else {
                    frameWidth = stageWidth - padding;
                    frameHeight = frameWidth / ratio;
                }

                const frameLeft = (stageWidth - frameWidth) / 2;
                const frameTop = (stageHeight - frameHeight) / 2;
                const scale = Math.max(frameWidth / source.naturalWidth, frameHeight / source.naturalHeight) * zoom;
                const displayWidth = source.naturalWidth * scale;
                const displayHeight = source.naturalHeight * scale;

                frame.style.width = frameWidth + 'px';
                frame.style.height = frameHeight + 'px';
                frame.style.left = frameLeft + 'px';
                frame.style.top = frameTop + 'px';
                image.style.width = displayWidth + 'px';
                image.style.height = displayHeight + 'px';

                if (position === null) {
                    position = {
                        x: (stageWidth - displayWidth) / 2,
                        y: (stageHeight - displayHeight) / 2,
                    };
                }

                position.x = Math.min(Math.max(position.x, frameLeft + frameWidth - displayWidth), frameLeft);
                position.y = Math.min(Math.max(position.y, frameTop + frameHeight - displayHeight), frameTop);
                image.style.left = position.x + 'px';
                image.style.top = position.y + 'px';

                return {
                    width: size.width,
                    height: size.height,
                    sx: (frameLeft - position.x) / scale,
                    sy: (frameTop - position.y) / scale,
                    sw: frameWidth / scale,
                    sh: frameHeight / scale,
                };
            }

            function toFile(dataUrl, fileName) {
                const segments = dataUrl.split(',');
                const mime = segments[0].match(/:(.*?);/)[1];
                const binary = atob(segments[1]);
                const bytes = new Uint8Array(binary.length);

                for (let index = 0; index < binary.length; index++) {
                    bytes[index] = binary.charCodeAt(index);
                }

                return new File([bytes], fileName, {
                    type: mime,
                    lastModified: Date.now(),
                });
            }

            function applyCrop() {
                const crop = geometry();
                const file = selectedFile();

                if (!crop || !file) {
                    return;
                }

                preview.width = crop.width;
                preview.height = crop.height;

                const context = preview.getContext('2d');
                context.imageSmoothingEnabled = true;
                context.imageSmoothingQuality = 'high';
                context.drawImage(source, crop.sx, crop.sy, crop.sw, crop.sh, 0, 0, crop.width, crop.height);

                const dataUrl = preview.toDataURL(file.type || 'image/jpeg', 0.9);
                const transfer = new DataTransfer();
                transfer.items.add(toFile(dataUrl, file.name));
                input.files = transfer.files;
                previewWrap.classList.remove('d-none');
                status.textContent = 'Cropped to ' + crop.width + ' × ' + crop.height + '.';
            }

            input.addEventListener('change', function () {
                originalFile = input.files && input.files[0] ? input.files[0] : null;
                const file = originalFile;
                source = null;
                position = null;
                stage.classList.add('d-none');
                applyButton.classList.add('d-none');
                previewWrap.classList.add('d-none');
                status.textContent = '';

                if (!file || !file.type.startsWith('image/')) {
                    return;
                }

                const objectUrl = URL.createObjectURL(file);
                const preview = new Image();

                preview.onload = function () {
                    source = preview;
                    zoom = 1;
                    zoomInput.value = '1';
                    stage.classList.remove('d-none');
                    applyButton.classList.remove('d-none');
                    geometry();
                    applyCrop();
                };

                preview.onerror = function () {
                    status.textContent = 'Could not read this image.';
                };

                preview.src = objectUrl;
            });

            stage.addEventListener('pointerdown', function (event) {
                if (!source || !position) {
                    return;
                }

                event.preventDefault();

                drag = {
                    x: event.clientX,
                    y: event.clientY,
                    left: position.x,
                    top: position.y,
                };

                stage.classList.add('is-dragging');
                stage.setPointerCapture(event.pointerId);
            });

            stage.addEventListener('pointermove', function (event) {
                if (!drag) {
                    return;
                }

                position.x = drag.left + (event.clientX - drag.x);
                position.y = drag.top + (event.clientY - drag.y);
                geometry();
                applyCrop();
            });

            function endDrag() {
                if (!drag) {
                    return;
                }

                drag = null;
                stage.classList.remove('is-dragging');
                applyCrop();
            }

            stage.addEventListener('pointerup', endDrag);
            stage.addEventListener('pointercancel', endDrag);

            function refreshCrop() {
                position = null;
                geometry();
                applyCrop();
            }

            [widthInput, heightInput].forEach(function (element) {
                element.addEventListener('input', refreshCrop);
                element.addEventListener('change', refreshCrop);
            });

            zoomInput.addEventListener('input', function () {
                zoom = parseFloat(zoomInput.value) || 1;
                refreshCrop();
            });

            applyButton.addEventListener('click', applyCrop);

            if (form) {
                form.addEventListener('submit', function () {
                    applyCrop();
                });
            }
        });
    </script>
@endpushOnce
