@if (session('success'))
  <div class="flash ok" role="status"><x-icon name="check-circle" size="18" /> <span>{{ session('success') }}</span></div>
@endif

@if (session('error'))
  <div class="flash err" role="alert"><x-icon name="alert" size="18" /> <span>{{ session('error') }}</span></div>
@endif

@if ($errors->any() && ! $errors->has('email') && ! $errors->has('password'))
  <div class="flash err" role="alert"><x-icon name="alert" size="18" /> <span>Periksa kembali isian formulir. Beberapa data belum valid.</span></div>
@endif
