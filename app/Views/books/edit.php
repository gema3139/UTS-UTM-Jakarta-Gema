<?= $this->extend('template/app'); ?>

<?= $this->section('content'); ?>

<h2>Edit Buku</h2>

<form action="/books/update/<?= $book['id']; ?>" method="post">

<div class="mb-3">
<label>Judul</label>
<input type="text" name="title" class="form-control"
value="<?= $book['title']; ?>">
</div>

<div class="mb-3">
<label>Author</label>
<input type="text" name="author" class="form-control"
value="<?= $book['author']; ?>">
</div>

<div class="mb-3">
<label>Publisher</label>
<input type="text" name="publisher" class="form-control"
value="<?= $book['publisher']; ?>">
</div>

<div class="mb-3">
<label>Year</label>
<input type="year" name="year" class="form-control"
value="<?= $book['year']; ?>">
</div>

<button type="submit" class="btn btn-primary">
Update
</button>

</form>

<?= $this->endSection(); ?>