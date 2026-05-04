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
    <div class="mb-3">
    <label>Category</label>

    <select name="category" class="form-control">

        <option value="Food" <?= ($expense['category'] == 'Food') ? 'selected' : '' ?>>Food</option>

        <option value="Bills" <?= ($expense['category'] == 'Bills') ? 'selected' : '' ?>>Bills</option>

        <option value="Fuel" <?= ($expense['category'] == 'Fuel') ? 'selected' : '' ?>>Fuel</option>

        <option value="Shopping" <?= ($expense['category'] == 'Shopping') ? 'selected' : '' ?>>Shopping</option>

        <option value="Education" <?= ($expense['category'] == 'Education') ? 'selected' : '' ?>>Education</option>

    </select>
</div>


    <button class="btn btn-success">Update</button>

</form>

<?= $this->endSection() ?>