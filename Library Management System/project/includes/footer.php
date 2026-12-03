<footer class="py-3 bg-dark text-light mt-auto">
    <div class="container d-flex flex-wrap justify-content-between align-items-center">
        <small>&copy; <?php echo date('Y'); ?> Library Management System. All rights reserved.</small>
        <small class="text-secondary">Built with PHP, MySQL &amp; Bootstrap</small>
    </div>
</footer>

</body>
<script src="js/bootstrap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/rateYo/2.3.2/jquery.rateyo.min.js"></script>
<script>
    $(function() {

        $("#rateYo").rateYo({
            onSet: function(rating, rateYoInstance) {
                $('#rating').val(rating);
            }
        });
    });
</script>

</html>