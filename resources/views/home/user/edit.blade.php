@extends('layouts.master')
@section('content')
<div class="content-wrapper">
  <!-- Content Header (Page header) -->
  
  <!-- /.content-header -->

  <section class="content">
    <div class="row">
      <div class="col-lg-12">
        <div class="card">
          <div class="card-header">
            <h3>Edit Data User</h3>
          </div>

          <div class="card-body">
            <form action="{{ route('users.update', $user->id) }}" method="POST">
              @csrf
              {{-- jika menggunakan route resource dan PUT --}}
              @method('PUT') {{-- sesuai gambar memakai POST; ganti ke @method('PUT') bila perlu --}}

              <div class="mb-3">
                <label for="name" class="form-label">Name</label>
                <input type="text" class="form-control" name="name" id="name"
                       aria-describedby="helpId" placeholder="" value="{{ $user->name }}" />
                @error('name')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="text" class="form-control" name="email" id="email"
                       aria-describedby="helpId" placeholder="" value="{{ $user->email }}" />
                @error('email')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>

              <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input type="password" class="form-control" name="password" id="password"
                       aria-describedby="helpId" placeholder="" />
                @error('password')
                  <div class="alert alert-danger mt-2">{{ $message }}</div>
                @enderror
              </div>

              <button class="btn btn-primary" type="submit">Simpan</button>
              <a class="btn btn-warning" href="{{ route('users.index') }}">Kembali ke Halaman User</a>
            </form>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection
