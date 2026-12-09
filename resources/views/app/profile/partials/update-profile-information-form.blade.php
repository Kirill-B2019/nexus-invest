@push('styles')
    <link rel="stylesheet" href="{{ asset('app/css/vendor/cropper.min.css') }}">
@endpush

<section>
    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form id="profile-form" method="post" action="{{ route('profile.update') }}" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div class="nk-field nk-mb-2">
            <span class="nk-label">{{ __('Фото профиля') }}</span>
            <label class="nk-btn outline nk-profile-upload" for="profilePhotoInput" title="{{ __('Выбрать изображение') }}">
                <x-nexus-icon name="upload" :size="16" />
                <span>{{ __('Выбрать файл') }}</span>
                <input type="file" class="nk-sr-only" id="profilePhotoInput" name="photo" accept=".jpg,.jpeg,.png,.gif,.webp">
            </label>
            <span class="nk-hint">{{ __('JPEG, PNG, GIF или WebP, не более 2 МБ. Выделите область для аватара.') }}</span>
            @error('photo')
                <div class="nk-error">{{ $message }}</div>
            @enderror
            @if($user->profile_photo_path)
                <div class="nk-flex">
                    <input type="checkbox" class="nk-checkbox" id="remove_photo" name="remove_photo" value="1">
                    <label class="nk-label" for="remove_photo">{{ __('Удалить текущее фото') }}</label>
                </div>
            @endif
            <div class="nk-profile-cropper" id="profileCropperRow" hidden>
                <div class="nk-profile-cropper-image" id="profileCropperContainer">
                    <img id="profileCropperImage" alt="" src="data:image/gif;base64,R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs=">
                </div>
                <div class="nk-profile-cropper-preview profile-cropper-preview"></div>
                <button type="button" class="nk-btn outline sm nk-profile-cropper-cancel" id="cancelProfileCrop">{{ __('Отмена') }}</button>
            </div>
        </div>

        <div class="nk-field nk-mb-2">
            <label for="name" class="nk-label">{{ __('Имя') }}</label>
            <input id="name" name="name" type="text" class="nk-input {{ $errors->has('name') ? 'is-invalid' : '' }}" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
            @error('name')
                <div class="nk-error">{{ $message }}</div>
            @enderror
        </div>

        <div class="nk-field nk-mb-2">
            <label for="email" class="nk-label">{{ __('Email') }}</label>
            <input id="email" name="email" type="email" class="nk-input {{ $errors->has('email') ? 'is-invalid' : '' }}" value="{{ old('email', $user->email) }}" required autocomplete="username">
            @error('email')
                <div class="nk-error">{{ $message }}</div>
            @enderror

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <p class="nk-hint">
                    {{ __('Email не подтверждён.') }}
                    <button form="send-verification" type="submit" class="nk-link nk-inline-button">{{ __('Отправить письмо повторно') }}</button>
                </p>
                @if (session('status') === 'verification-link-sent')
                    <p class="nk-success">{{ __('Ссылка для подтверждения отправлена на вашу почту.') }}</p>
                @endif
            @endif
        </div>

        <div class="nk-flex nk-mt-2">
            <button type="submit" class="nk-btn primary">{{ __('Сохранить') }}</button>
        </div>
    </form>
</section>

@push('scripts')
<script src="{{ asset('app/js/vendor/cropper.min.js') }}"></script>
<script>
(function() {
    var profilePhotoInput = document.getElementById('profilePhotoInput');
    var profileCropperRow = document.getElementById('profileCropperRow');
    var profileCropperImage = document.getElementById('profileCropperImage');
    var profileCropperContainer = document.getElementById('profileCropperContainer');
    var cancelProfileCrop = document.getElementById('cancelProfileCrop');
    var profileForm = document.getElementById('profile-form');
    var profileCropper = null;
    var profileCropperFile = null;

    if (!profilePhotoInput || !profileForm) return;

    function clearCropper() {
        if (profileCropper) { profileCropper.destroy(); profileCropper = null; }
        profileCropperRow.hidden = true;
        profileCropperFile = null;
        profilePhotoInput.value = '';
    }

    cancelProfileCrop?.addEventListener('click', clearCropper);

    profilePhotoInput.addEventListener('change', function(e) {
        var file = (e.target.files || [])[0];
        if (!file || !file.type.match(/^image\/(jpeg|png|gif|webp)$/i)) {
            if (profileCropper) { profileCropper.destroy(); profileCropper = null; }
            profileCropperRow.hidden = true;
            profileCropperFile = null;
            return;
        }
        profileCropperFile = file;
        if (profileCropper) { profileCropper.destroy(); profileCropper = null; }
        var url = URL.createObjectURL(file);
        profileCropperImage.src = url;
        profileCropperRow.hidden = false;

        setTimeout(function() {
            profileCropper = new Cropper(profileCropperImage, {
                aspectRatio: 1,
                viewMode: 1,
                dragMode: 'move',
                autoCropArea: 0.8,
                restore: false,
                guides: true,
                center: true,
                highlight: false,
                cropBoxMovable: true,
                cropBoxResizable: true,
                toggleDragModeOnDblclick: false,
                preview: '.profile-cropper-preview'
            });
        }, 100);
    });

    profileForm.addEventListener('submit', function(e) {
        if (!profileCropper) return;
        e.preventDefault();
        var maxSize = 512;
        profileCropper.getCroppedCanvas({ width: maxSize, height: maxSize, imageSmoothingEnabled: true, imageSmoothingQuality: 'high' })
            .toBlob(function(blob) {
                if (!blob) { profileForm.submit(); return; }
                var dt = new DataTransfer();
                var ext = (profileCropperFile && profileCropperFile.name) ? profileCropperFile.name.split('.').pop() : 'jpg';
                var name = 'photo.' + (ext.toLowerCase() === 'png' ? 'png' : ext.toLowerCase() === 'webp' ? 'webp' : 'jpg');
                dt.items.add(new File([blob], name, { type: blob.type }));
                profilePhotoInput.files = dt.files;
                profileCropper.destroy();
                profileCropper = null;
                profileCropperRow.hidden = true;
                profileForm.submit();
            }, 'image/jpeg', 0.92);
    });
})();
</script>
@endpush
