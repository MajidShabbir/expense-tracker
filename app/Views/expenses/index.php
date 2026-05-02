<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h3>Expenses</h3>

<a href="/expenses/create" class="btn btn-primary mb-3">Add Expense</a>

<table class="table table-bordered">
    <tr>
        <th>Title</th>
        <th>Amount</th>
        <th>Date</th>
    </tr>

    <?php foreach($expenses as $e): ?>
    <tr>
        <td><?= $e['title'] ?></td>
        <td><?= $e['amount'] ?></td>
        <td><?= $e['date'] ?></td>
    </tr>

    <td>
        <a href="/expenses/delete/<?= $e['id'] ?>" 
           class="btn btn-danger btn-sm"
           onclick="return confirm('Are you sure?')">
           Delete
        </a>

    </td>
     <td>
    <a href="/expenses/edit/<?= $e['id'] ?>" class="btn btn-warning btn-sm">
    Edit
</a>
    </td>
    <?php endforeach; ?>
</table>

<?= $this->endSection() ?>