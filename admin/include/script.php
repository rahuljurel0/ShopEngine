<!-- Bootstrap 5 Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

<!-- Chart.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js" crossorigin="anonymous"></script>


<!-- Simple DataTables -->
<script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
<script src="js/datatables-simple-demo.js"></script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"
  integrity="sha256-3gJwYp4p4Dmnk4bGkM7YfTT+/b4OmK6H0b4bvvZ8Ej8=" crossorigin="anonymous"></script>

<!-- CKEditor JS -->
<script src="https://cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

<!-- CKEditor Initialization -->
<script>
  $(document).ready(function () {
    CKEDITOR.replace('description', {
      height: 150,
      removePlugins: 'elementspath',
      resize_enabled: false,
      toolbar: [
        ['Bold', 'Italic', 'Underline'],
        ['NumberedList', 'BulletedList'],
        ['Link', 'Unlink'],
        ['Image'],
        ['Source']
      ]
    });
  });
</script>

<!-- Custom Scripts -->
<script src="js/scripts.js"></script>