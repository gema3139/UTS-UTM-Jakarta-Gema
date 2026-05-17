<?= $this->extend('template/app'); ?>

<?= $this->section('content'); ?>

<h2>Tambah Buku</h2>

<form action="/books/store" method="post">

<div class="mb-3">
<label>Judul</label>
<input type="text" name="title" class="form-control">
</div>

<div class="mb-3">
<label>Author</label>
<input type="text" name="author" class="form-control">
</div>

<div class="mb-3">
<label>Publisher</label>
<input type="text" name="publisher" class="form-control">
</div>

<div class="mb-3">
<label>Year</label>
<input type="year" name="year" class="form-control">
</div>

<button type="submit" class="btn btn-success">
Simpan
</button>

</form>

<?= $this->endSection(); ?>