        </div>
        <footer class="main-footer">
            <strong>Copyright &copy; <?php echo date('Y'); ?> ClinicDesk.</strong>
            All rights reserved.
            <div class="float-right d-none d-sm-inline-block">
                <b>Version</b> 1.0
            </div>
        </footer>
    </div>
    
    <!-- jQuery (local) -->
    <script src="<?php echo APP_URL; ?>/public/assets/adminlte/plugins/jquery/jquery.min.js"></script>
    
    <!-- Bootstrap JS (local) -->
    <script src="<?php echo APP_URL; ?>/public/assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
    
    <!-- OverlayScrollbars JS (local) -->
    <script src="<?php echo APP_URL; ?>/public/assets/adminlte/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
    
    <!-- AdminLTE JS (local) -->
    <script src="<?php echo APP_URL; ?>/public/assets/adminlte/js/adminlte.min.js"></script>
</body>
</html>

<?php
if (isset($_SESSION['flash'])) {
    unset($_SESSION['flash']);
}
?>