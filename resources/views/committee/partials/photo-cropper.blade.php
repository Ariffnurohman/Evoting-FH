@props([
    'existingPhotoUrl' => null,
    'label' => 'Foto Pasangan Calon',
    'isEdit' => false,
])

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.css">

<div class="sm:col-span-2 space-y-3" id="photoUploaderWrapper">
    <label for="photo" class="block text-xs font-bold uppercase tracking-wider text-[#0B1F3A]">
        {{ $label }} <span class="text-slate-400 font-normal">({{ $isEdit ? 'Opsional, ' : '' }}JPG/PNG/WEBP, Maks 2MB)</span>
    </label>

    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 p-4 rounded-2xl bg-slate-50 border border-slate-200/90">
        <!-- Pratinjau Ukuran Kartu Kandidat (Rasio 4:3 Paslon) -->
        <div class="shrink-0">
            <div id="photoPreviewBox"
                 class="w-36 h-28 rounded-2xl bg-gradient-to-b from-slate-100 to-slate-200 border-2 border-[#C9A227] shadow-sm overflow-hidden flex items-center justify-center relative">
                @if ($existingPhotoUrl)
                    <img id="photoPreviewImg"
                         src="{{ $existingPhotoUrl }}"
                         alt="Pratinjau Foto Kandidat"
                         class="w-full h-full object-cover object-top">
                    <div id="photoPreviewPlaceholder" class="hidden flex-col items-center justify-center text-center text-[11px] font-semibold text-slate-400 px-2 h-full">
                        <span>Belum Ada</span>
                        <span>Foto</span>
                    </div>
                @else
                    <img id="photoPreviewImg"
                         src=""
                         alt="Pratinjau Foto Kandidat"
                         class="hidden w-full h-full object-cover object-top">
                    <div id="photoPreviewPlaceholder" class="flex flex-col items-center justify-center text-center text-[11px] font-semibold text-slate-400 px-2 h-full">
                        <span>Pratinjau</span>
                        <span>4 : 3</span>
                    </div>
                @endif
            </div>
        </div>

        <!-- Input File & Tombol Buka Editor Crop -->
        <div class="flex-1 min-w-0 space-y-2.5 w-full">
            <input
                id="photo"
                type="file"
                name="photo"
                accept="image/jpeg,image/png,image/webp"
                class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#0B1F3A] file:text-white hover:file:bg-[#132F56] cursor-pointer"
            >

            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                        id="btnOpenCropper"
                        class="{{ $existingPhotoUrl ? 'inline-flex' : 'hidden' }} items-center gap-1.5 px-3.5 py-1.5 rounded-lg bg-[#C9A227] hover:bg-[#b5901f] text-[#0B1F3A] text-xs font-bold shadow-sm transition cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 3v14a2 2 0 002 2h14M17 21V7a2 2 0 00-2-2H3" />
                    </svg>
                    <span>Sesuaikan / Crop Foto</span>
                </button>

                <span id="cropStatusBadge" class="hidden px-2.5 py-1 rounded-md bg-emerald-100 text-emerald-800 text-[11px] font-semibold">
                    Foto sudah disesuaikan
                </span>
            </div>

            <p class="text-[11px] text-slate-500 leading-relaxed">
                Gunakan rasio <strong>4:3 (Paslon)</strong> agar foto pasangan Ketua &amp; Wakil Ketua mengisi bingkai kartu secara penuh tanpa ruang kosong.
            </p>
        </div>
    </div>
</div>

<!-- Modal Editor & Crop Foto -->
<div id="photoCropModal"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/75 backdrop-blur-sm p-4"
     role="dialog"
     aria-modal="true"
     aria-labelledby="cropModalTitle">
    <div class="bg-white rounded-2xl max-w-3xl w-full shadow-2xl border border-slate-200 overflow-hidden flex flex-col max-h-[92vh]">
        <!-- Header Modal -->
        <div class="bg-[#0B1F3A] px-6 py-4 flex items-center justify-between shrink-0">
            <div>
                <h3 id="cropModalTitle" class="text-sm font-bold text-white">Sesuaikan &amp; Potong Foto Kandidat</h3>
                <p class="text-[11px] text-[#C9A227]">Geser, perbesar/perkecil (zoom), atau putar foto agar pas di bingkai kartu.</p>
            </div>
            <button type="button" id="btnCloseCropModal" aria-label="Tutup Editor" class="text-slate-300 hover:text-white p-1 cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Area Kanvas Cropper -->
        <div class="p-5 bg-slate-900/95 flex-1 min-h-[280px] max-h-[55vh] flex items-center justify-center overflow-hidden">
            <div class="w-full h-[46vh] flex items-center justify-center">
                <img id="cropperTargetImg" src="" alt="Area Crop Foto" class="max-w-full max-h-full block">
            </div>
        </div>

        <!-- Toolbar Kontrol Edit -->
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 space-y-3 shrink-0">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <!-- Pilihan Rasio -->
                <div class="flex flex-wrap items-center gap-1.5">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-500 mr-1">Rasio:</span>
                    <button type="button" data-aspect="1.3333333333"
                            class="aspect-btn px-2.5 py-1 rounded-lg text-xs font-bold bg-[#0B1F3A] text-white transition cursor-pointer">
                        4:3 (Paslon)
                    </button>
                    <button type="button" data-aspect="1"
                            class="aspect-btn px-2.5 py-1 rounded-lg text-xs font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                        1:1 (Persegi)
                    </button>
                    <button type="button" data-aspect="0.75"
                            class="aspect-btn px-2.5 py-1 rounded-lg text-xs font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                        3:4 (Potret)
                    </button>
                    <button type="button" data-aspect="NaN"
                            class="aspect-btn px-2.5 py-1 rounded-lg text-xs font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 transition cursor-pointer">
                        Bebas
                    </button>
                </div>

                <!-- Tombol Zoom, Rotate, Flip & Reset -->
                <div class="flex flex-wrap items-center gap-1.5">
                    <button type="button" id="btnZoomOut" title="Perkecil (Zoom Out)"
                            class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-bold transition cursor-pointer">
                        &minus; Zoom
                    </button>
                    <button type="button" id="btnZoomIn" title="Perbesar (Zoom In)"
                            class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-bold transition cursor-pointer">
                        + Zoom
                    </button>
                    <button type="button" id="btnRotateLeft" title="Putar Kiri 90°"
                            class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition cursor-pointer">
                        &#8634; -90&deg;
                    </button>
                    <button type="button" id="btnRotateRight" title="Putar Kanan 90°"
                            class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition cursor-pointer">
                        &#8635; +90&deg;
                    </button>
                    <button type="button" id="btnFlipX" title="Balik Horizontal"
                            class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-300 hover:bg-slate-100 text-slate-700 text-xs font-semibold transition cursor-pointer">
                        &#8644; Balik
                    </button>
                    <button type="button" id="btnResetCrop" title="Reset ke Awal"
                            class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-300 hover:bg-slate-100 text-slate-600 text-xs font-semibold transition cursor-pointer">
                        Reset
                    </button>
                </div>
            </div>

            <!-- Footer Aksi Modal -->
            <div class="pt-3 border-t border-slate-200/80 flex items-center justify-between gap-3">
                <p class="text-[11px] text-slate-500 hidden sm:block">
                    Tips: Pastikan area kotak membingkai wajah kedua pasangan calon tanpa sisa ruang kosong berlebih.
                </p>
                <div class="flex items-center gap-2 ml-auto">
                    <button type="button" id="btnCancelCrop"
                            class="px-4 py-2 rounded-xl border border-slate-300 bg-white text-slate-700 hover:bg-slate-100 text-xs font-semibold transition cursor-pointer">
                        Batal
                    </button>
                    <button type="button" id="btnApplyCrop"
                            class="px-5 py-2 rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-white text-xs font-bold shadow-sm transition cursor-pointer">
                        Terapkan Potongan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/cropperjs@1.6.2/dist/cropper.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const fileInput = document.getElementById('photo');
    const previewImg = document.getElementById('photoPreviewImg');
    const previewPlaceholder = document.getElementById('photoPreviewPlaceholder');
    const btnOpenCropper = document.getElementById('btnOpenCropper');
    const cropStatusBadge = document.getElementById('cropStatusBadge');

    const modal = document.getElementById('photoCropModal');
    const targetImg = document.getElementById('cropperTargetImg');
    const btnClose = document.getElementById('btnCloseCropModal');
    const btnCancel = document.getElementById('btnCancelCrop');
    const btnApply = document.getElementById('btnApplyCrop');

    if (!fileInput || !modal || !targetImg) return;

    let cropper = null;
    let rawSourceUrl = @json($existingPhotoUrl);
    let currentFileName = 'kandidat-photo.png';
    let currentMimeType = 'image/png';
    let scaleX = 1;

    function openCropModal(imageSrc) {
        if (!imageSrc) return;

        if (cropper) {
            cropper.destroy();
            cropper = null;
        }

        scaleX = 1;
        targetImg.src = imageSrc;
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';

        targetImg.onload = () => {
            cropper = new Cropper(targetImg, {
                aspectRatio: 4 / 3,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 0.95,
                restore: false,
                guides: true,
                center: true,
                highlight: false,
                cropBoxMovable: true,
                cropBoxResizable: true,
                toggleDragModeOnDblclick: false,
            });
        };
    }

    function closeCropModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
        if (cropper) {
            cropper.destroy();
            cropper = null;
        }
    }

    fileInput.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;

        currentFileName = file.name;
        currentMimeType = file.type || 'image/jpeg';

        const reader = new FileReader();
        reader.onload = (ev) => {
            rawSourceUrl = ev.target.result;
            previewImg.src = rawSourceUrl;
            previewImg.classList.remove('hidden');
            if (previewPlaceholder) previewPlaceholder.classList.add('hidden');
            btnOpenCropper.classList.remove('hidden');
            btnOpenCropper.classList.add('inline-flex');
            cropStatusBadge.classList.add('hidden');

            openCropModal(rawSourceUrl);
        };
        reader.readAsDataURL(file);
    });

    btnOpenCropper.addEventListener('click', () => {
        if (rawSourceUrl) {
            openCropModal(rawSourceUrl);
        }
    });

    document.getElementById('btnZoomIn')?.addEventListener('click', () => cropper?.zoom(0.1));
    document.getElementById('btnZoomOut')?.addEventListener('click', () => cropper?.zoom(-0.1));
    document.getElementById('btnRotateLeft')?.addEventListener('click', () => cropper?.rotate(-90));
    document.getElementById('btnRotateRight')?.addEventListener('click', () => cropper?.rotate(90));
    document.getElementById('btnFlipX')?.addEventListener('click', () => {
        if (!cropper) return;
        scaleX = scaleX === 1 ? -1 : 1;
        cropper.scaleX(scaleX);
    });
    document.getElementById('btnResetCrop')?.addEventListener('click', () => {
        if (!cropper) return;
        scaleX = 1;
        cropper.reset();
    });

    document.querySelectorAll('.aspect-btn').forEach(btn => {
        btn.addEventListener('click', () => {
            if (!cropper) return;
            const ratio = parseFloat(btn.getAttribute('data-aspect'));
            cropper.setAspectRatio(ratio);

            document.querySelectorAll('.aspect-btn').forEach(b => {
                b.className = 'aspect-btn px-2.5 py-1 rounded-lg text-xs font-semibold bg-white border border-slate-300 text-slate-700 hover:bg-slate-100 transition cursor-pointer';
            });
            btn.className = 'aspect-btn px-2.5 py-1 rounded-lg text-xs font-bold bg-[#0B1F3A] text-white transition cursor-pointer';
        });
    });

    btnApply.addEventListener('click', () => {
        if (!cropper) return;

        const isTransparent = ['image/png', 'image/webp'].includes(currentMimeType);
        const exportMime = isTransparent ? 'image/png' : 'image/jpeg';
        const exportExt = isTransparent ? 'png' : 'jpg';

        const canvas = cropper.getCroppedCanvas({
            maxWidth: 960,
            maxHeight: 720,
            fillColor: isTransparent ? 'transparent' : '#ffffff',
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        });

        if (!canvas) return;

        canvas.toBlob((blob) => {
            if (!blob) return;

            const baseName = currentFileName.replace(/\.[^/.]+$/, '') || 'kandidat';
            const croppedFile = new File([blob], `${baseName}-cropped.${exportExt}`, {
                type: exportMime,
                lastModified: Date.now(),
            });

            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(croppedFile);
            fileInput.files = dataTransfer.files;

            const croppedPreviewUrl = URL.createObjectURL(blob);
            previewImg.src = croppedPreviewUrl;
            previewImg.classList.remove('hidden');
            if (previewPlaceholder) previewPlaceholder.classList.add('hidden');
            btnOpenCropper.classList.remove('hidden');
            btnOpenCropper.classList.add('inline-flex');
            cropStatusBadge.classList.remove('hidden');

            closeCropModal();
        }, exportMime, 0.92);
    });

    btnClose.addEventListener('click', closeCropModal);
    btnCancel.addEventListener('click', closeCropModal);
    modal.addEventListener('click', (e) => {
        if (e.target === modal) closeCropModal();
    });
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeCropModal();
        }
    });
});
</script>