@extends('layouts.admin')
@section('title','Buku')

@section('content')
<h1>Buku</h1>

<div class="top-bar">
<input type="text" placeholder="🔍 Cari buku...">
<button class="add-btn">+ Tambah Buku</button>
</div>

<table class="book-table">
<thead>
<tr>
<th>Buku</th>
<th>Penulis</th>
<th>Penerbit</th>
<th>Tahun</th>
<th>Halaman</th>
<th>Stok</th>
<th>Aksi</th>
</tr>
</thead>
<tbody>
<!-- isi data -->
</tbody>
</table>
@endsection
