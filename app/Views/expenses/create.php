<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h3>Add Expense</h3>

<form method="post" action="/expenses/store">

    <div class="mb-3">
        <label>Title</label>
        <input type="text" name="title" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Amount</label>
        <input type="number" name="amount" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Date</label>
        <input type="date" name="date" class="form-control" required>
    </div>
    <div class="mb-3">

    <label>Category</label>

    <select name="category" class="form-control">

        <option value="Food">Food</option>

        <option value="Bills">Bills</option>

        <option value="Fuel">Fuel</option>

        <option value="Shopping">Shopping</option>

        <option value="Education">Education</option>

    </select>

</div>

    <button class="btn btn-success">Save</button>

</form>

<?= $this->endSection() ?>