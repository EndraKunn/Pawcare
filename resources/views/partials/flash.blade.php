@if (session('success'))
  <div class="flash ok" role="status">
    <span>{{ session('success') }}</span>
  </div>
@endif

@if (session('error'))
  <div class="flash err" role="alert">
    <span>{{ session('error') }}</span>
  </div>
@endif

@if ($errors->any() && ! $errors->has('email') && ! $errors->has('password'))
  <div class="flash err" role="alert">
    <strong>Periksa kembali:</strong>
    <ul style="margin:6px 0 0 20px">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif
