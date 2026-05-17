<?= $this->extend('template/app'); ?>

<?= $this->section('content'); ?>

<div class="container mt-4">

    <div class="card shadow border-0">
        
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h3 class="mb-0">📚 Data Buku Perpustakaan UTM Jakarta</h3>

            <a href="/books/create" class="btn btn-success">
                + Tambah Buku
            </a>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-hover table-bordered align-middle">

                    <thead class="table-primary text-center">
                        <tr>
                            <th>ID</th>
                            <th>Judul</th>
                            <th>Author</th>
                            <th>Publisher</th>
                            <th>Year</th>
                            <th width="180">Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach($books as $book): ?>

                        <tr>
                            <td class="text-center">
                                <?= $book['id']; ?>
                            </td>

                            <td>
                                <strong><?= $book['title']; ?></strong>
                            </td>

                            <td>
                                <?= $book['author']; ?>
                            </td>

                            <td>
                                <?= $book['publisher']; ?>
                            </td>

                            <td class="text-center">
                                <?= $book['year']; ?>
                            </td>

                            <td class="text-center">

                                <a href="/books/edit/<?= $book['id']; ?>" 
                                   class="btn btn-warning btn-sm">
                                    ✏ Edit
                                </a>

                                <a href="/books/delete/<?= $book['id']; ?>" 
                                   class="btn btn-danger btn-sm"
                                   onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                    🗑 Delete
                                </a>

                            </td>
                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>
    </div>

</div>

<?= $this->endSection(); ?>