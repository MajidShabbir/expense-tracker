<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h3>Edit Expense</h3>

<form method="post" action="/expenses/update/<?= $expense['id'] ?>">

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" value="<?= $expense['title'] ?>" class="form-control">
    </div>

    <div class="mb-3">
        <label>Amount</label>
        <input type="number" name="amount" value="<?= $expense['amount'] ?>" class="form-control">
    </div>

    <div class="mb-3">
        <label>Date</label>
        <input type="date" name="date" value="<?= $expense['date'] ?>" class="form-control">
    </div>

    <button class="btn btn-success">Update</button>

</form>

<?= $this->endSection() ?>