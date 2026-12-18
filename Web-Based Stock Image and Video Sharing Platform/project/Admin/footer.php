        </div>
    </div>
<script src="js/materialize.js"></script>
<script src="//cdn.jsdelivr.net/npm/alertifyjs@1.13.1/build/alertify.min.js"></script>
<script>
    <?php if ($alert == true) {
    ?>
        alertify.set('notifier', 'position', 'top-right');
        alertify.notify('Admin Registered Successfully', 'success', 5, function() {

        });
    <?php  } ?>
</script>
</body>
</html>
