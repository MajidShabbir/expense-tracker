<?= $this->extend('layout/auth') ?>

<?= $this->section('content') ?>

<div class="container d-flex justify-content-center align-items-center h-100">

    <div class="col-md-5">

        <div class="card shadow-lg p-4 border-0 rounded-4">

            <h3 class="text-center mb-4">Create Account 🚀</h3>
            
    <!-- 🔴 ERROR MESSAGES (YAHAN ADD KARO) -->
    <?php if(session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger">
            <?php foreach(session()->getFlashdata('errors') as $error): ?>
                <p class="mb-0"><?= $error ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- SUCCESS MESSAGE -->
    <?php if(session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <!-- FORM -->

            <form method="post" action="/register">

                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input type="text" name="name" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>

                <button class="btn btn-primary w-100">
                    Register
                </button>

            </form>

        </div>

    </div>

</div>

<?= $this->endSection() ?>