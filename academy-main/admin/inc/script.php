<?php
// inc/script.php
// $basePath should be defined by admin/inc/header.php
$basePath = $basePath ?? './';
?>
    <!-- Content End (closing tags are placed by this include) -->

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>
</div> <!-- end container-xxl -->

    <!-- JavaScript Libraries -->
    <script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= $basePath ?>lib/chart/chart.min.js"></script>
    <script src="<?= $basePath ?>lib/easing/easing.min.js"></script>
    <script src="<?= $basePath ?>lib/waypoints/waypoints.min.js"></script>
    <script src="<?= $basePath ?>lib/owlcarousel/owl.carousel.min.js"></script>
    <script src="<?= $basePath ?>lib/tempusdominus/js/moment.min.js"></script>
    <script src="<?= $basePath ?>lib/tempusdominus/js/moment-timezone.min.js"></script>
    <script src="<?= $basePath ?>lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
<!-- Template Javascript (WORLDISON's main script) -->
<script src="<?= $basePath ?>js/main.js"></script>

<!-- small script: hide spinner when page is loaded -->
<script>
  document.addEventListener('readystatechange', function() {
    const spinner = document.getElementById('spinner');
    if (!spinner) return;
    if (document.readyState === 'complete') {
      spinner.classList.remove('show');
    } else {
      spinner.classList.add('show');
    }
  });

  document.addEventListener('click', function(e) {
    if (!(e.target instanceof Element)) return;
    if (!e.target.closest('.sidebar-toggler')) return;
    e.preventDefault();
    document.querySelector('.sidebar')?.classList.toggle('open');
    document.querySelector('.content')?.classList.toggle('open');
  });
</script>
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@latest"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.table').forEach(table => {
    new simpleDatatables.DataTable(table, {
      searchable: true,
      fixedHeight: true,
      perPage: 10
    });
  });
});
</script>
</body>
</html>
