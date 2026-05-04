<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h3>Expenses</h3>


<a href="/expenses/create" class="btn btn-primary mb-3">Add Expense</a>


<table class="table table-bordered table-hover">

    <thead class="table-dark">
        <tr>
            <th>Title</th>
            <th>Amount</th>
            <th>Date</th>
            <th>Category</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody>

        <?php foreach($expenses as $e): ?>
        <tr>

            <td><?= $e['title'] ?></td>
            <td>Rs. <?= $e['amount'] ?></td>
            <td><?= $e['date'] ?></td>
            <td>
                <span class="badge bg-secondary">
                    <?= $e['category'] ?>
                </span>
            </td>

            <td class="d-flex gap-2">

                <a href="/expenses/edit/<?= $e['id'] ?>"
                   class="btn btn-warning btn-sm">
                    Edit
                </a>

                <a href="/expenses/delete/<?= $e['id'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Are you sure you want to delete this expense?')">
                    Delete
                </a>

            </td>

        </tr>
        <?php endforeach; ?>

    </tbody>

</table>
<?= $this->endSection() ?>