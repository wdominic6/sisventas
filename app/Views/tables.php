<?= $this->include('header') ?>

<!-- Page Wrapper -->
<div id="wrapper">

    <!-- Contenido principal simple de ejemplo -->
    <div class="container-fluid mt-4">

        <h1 class="h3 mb-4 text-gray-800">Listado de productos</h1>

        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Tabla con DataTables</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Producto</th>
                            <th>Precio</th>
                            <th>Stock</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td>1</td>
                            <td>Producto de ejemplo</td>
                            <td>100.00</td>
                            <td>10</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div><!-- /.container-fluid -->

</div><!-- /#wrapper -->

<!-- JS: primero jQuery, luego Bootstrap, luego DataTables y scripts de SB Admin -->

<script src="<?= base_url('vendor/jquery/jquery.min.js') ?>"></script>

<!-- Bootstrap que descargaste en public/bootstrap -->
<script src="<?= base_url('bootstrap/bootstrap-5.3.2-dist/js/bootstrap.bundle.min.js') ?>"></script>

<!-- Plugin de jQuery Easing (si lo copiaste junto con SB Admin) -->
<script src="<?= base_url('vendor/jquery-easing/jquery.easing.min.js') ?>"></script>

<!-- SB Admin 2 scripts -->
<script src="<?= base_url('js/sb-admin-2.min.js') ?>"></script>

<!-- DataTables -->
<script src="<?= base_url('vendor/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('vendor/datatables/dataTables.bootstrap4.min.js') ?>"></script>

<!-- Script para activar DataTables -->
<script>
    $(document).ready(function () {
        $('#dataTable').DataTable();
    });
</script>

</body>
</html>
