<?= $this->include('header') ?>

<div class="container py-4">

    <h1 class="mb-4">Sisventas</h1>

    <div class="row">
        <div class="col-md-4">
            <div class="card text-bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Ventas del día</h5>
                    <p class="card-text fs-4">S/ 0.00</p>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Fecha</th>
                    <th>Cliente</th>
                    <th>Total</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <td>1</td>
                    <td>2025-12-10</td>
                    <td>Cliente Demo</td>
                    <td>S/ 150.00</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>

</div>

<?= $this->include('sidebar') ?>
