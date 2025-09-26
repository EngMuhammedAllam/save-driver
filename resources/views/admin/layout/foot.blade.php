<script src=" {{ asset('admin/assets/libs/@popperjs/core/umd/popper.min.js')}}"></script>

<!-- Bootstrap JS -->
<script src=" {{ asset('admin/assets/libs/bootstrap/js/bootstrap.bundle.min.js')}}"></script>

<!-- Defaultmenu JS -->
<script src=" {{ asset('admin/assets/js/defaultmenu.min.js')}}"></script>

<!-- Node Waves JS-->
<script src=" {{ asset('admin/assets/libs/node-waves/waves.min.js')}}"></script>

<!-- Sticky JS -->
<script src=" {{ asset('admin/assets/js/sticky.js')}}"></script>

<!-- Simplebar JS -->
<script src=" {{ asset('admin/assets/libs/simplebar/simplebar.min.js')}}"></script>
<script src=" {{ asset('admin/assets/js/simplebar.js')}}"></script>

<!-- Color Picker JS -->
<script src=" {{ asset('admin/assets/libs/@simonwep/pickr/pickr.es5.min.js')}}"></script>


<!-- JSVector Maps JS -->
<script src=" {{ asset('admin/assets/libs/jsvectormap/js/jsvectormap.min.js')}}"></script>

<!-- JSVector Maps MapsJS -->
<script src=" {{ asset('admin/assets/libs/jsvectormap/maps/world-merc.js')}}"></script>

<!-- Apex Charts JS -->
<script src=" {{ asset('admin/assets/libs/apexcharts/apexcharts.min.js')}}"></script>

<!-- Chartjs Chart JS -->
<script src=" {{ asset('admin/assets/libs/chart.js/chart.min.js')}}"></script>

<!-- CRM-Dashboard -->
<script src=" {{ asset('admin/assets/js/crm-dashboard.js')}}"></script>


<!-- Custom-Switcher JS -->
<script src=" {{ asset('admin/assets/js/custom-switcher.min.js')}}"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.0.0/jquery.min.js" integrity="sha512-lzilC+JFd6YV8+vQRNRtU7DOqv5Sa9Ek53lXt/k91HZTJpytHS1L6l1mMKR9K6VVoDt4LiEXaa6XBrYk1YhGTQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<!-- Custom JS -->
<script src=" {{ asset('admin/assets/js/custom.js')}}"></script>

    <!-- Datatables Cdn -->
    <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.12.1/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.3.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.6/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

    <!-- Internal Datatables JS -->
    <script src="{{ asset('admin/assets/js/datatables.js')}}"></script>
<script>
    $(document).ready(function() {
        $('.data-table').DataTable();
    })  
</script>
@stack('js')
</body>

</html>