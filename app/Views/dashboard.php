<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<h3 class="mb-4">Dashboard</h3>

<div class="row">

    <!-- Total Expenses -->
    <div class="col-md-4">
        <div class="card text-white bg-primary mb-3 shadow">
            <div class="card-body">

                <h5>Total Expenses</h5>

                <h2>
                    Rs. <?= $total ?>
                </h2>

            </div>
        </div>
    </div>

    <!-- This Month -->
    <div class="col-md-4">
        <div class="card text-white bg-success mb-3 shadow">
            <div class="card-body">

                <h5>This Month</h5>

                <h2>
                    Rs. <?= $month ?>
                </h2>

            </div>
        </div>
    </div>

    <!-- Total Records -->
    <div class="col-md-4">
        <div class="card text-white bg-danger mb-3 shadow">
            <div class="card-body">

                <h5>Total Records</h5>

                <h2>
                    <?= $records ?>
                </h2>

            </div>
        </div>
    </div>

</div>

<!-- RECENT EXPENSES -->

<div class="card mt-4 shadow">

    <div class="card-body">

        <h4 class="mb-3">
            Recent Expenses
        </h4>

        <table class="table table-bordered table-hover">

            <thead class="table-dark">

                <tr>
                    <th>Title</th>
                    <th>Amount</th>
                    <th>Date</th>
                </tr>

            </thead>

            <tbody>

            <?php if(!empty($recentExpenses)): ?>

                <?php foreach($recentExpenses as $expense): ?>

                    <tr>

                        <td>
                            <?= $expense['title'] ?>
                        </td>

                        <td>
                            Rs. <?= $expense['amount'] ?>
                        </td>

                        <td>
                            <?= $expense['date'] ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="3" class="text-center">
                        No expenses found
                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

<!-- Quick Actions -->
<div class="card mt-4 shadow">
    <div class="card-body">
        <h5>Quick Actions</h5>

        <a href="/expenses" class="btn btn-dark me-2">
            View Expenses
        </a>

        <a href="/expenses/create" class="btn btn-primary">
            + Add Expense
        </a>

    </div>
</div>
<!-- RECENT EXPENSES -->

<div class="card mt-4 shadow">

    <div class="card-body">

        <h4 class="mb-3">
            Recent Expenses
        </h4>

        <table class="table table-bordered table-hover">

            <thead class="table-dark">

                <tr>
                    <th>Title</th>
                    <th>Amount</th>
                    <th>Date</th>
                </tr>

            </thead>

            <tbody>

            <?php if(!empty($recentExpenses)): ?>

                <?php foreach($recentExpenses as $expense): ?>

                    <tr>

                        <td>
                            <?= $expense['title'] ?>
                        </td>

                        <td>
                            Rs. <?= $expense['amount'] ?>
                        </td>

                        <td>
                            <?= $expense['date'] ?>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="3" class="text-center">
                        No expenses found
                    </td>

                </tr>

            <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>
<div class="card mt-4 shadow">
    <div class="card-body">
        <h4>Expense Chart</h4>
      
        <canvas id="expenseChart"></canvas>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>



<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener("DOMContentLoaded", function () {

    const rawData = <?= json_encode($chartData) ?>;

    const labels = rawData.map(item => item.date);
    const data   = rawData.map(item => item.amount);

    console.log("labels:", labels);
    console.log("data:", data);

    const ctx = document.getElementById('expenseChart');

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Daily Expenses',
                data: data,
                borderColor: '#0d6efd',
                backgroundColor: 'rgba(13,110,253,0.2)',
                fill: true,
                tension: 0.4,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });

});
</script>

<?= $this->endSection() ?>