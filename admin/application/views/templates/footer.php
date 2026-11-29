<footer class="app-footer">
		    <div class="container text-center py-3">
		         <!--/* This template is free as long as you keep the footer attribution link. If you'd like to use the template without the attribution link, you can buy the commercial license via our website: themes.3rdwavemedia.com Thank you for your support. :) */-->
            <small class="copyright">Designed with <span class="sr-only">love</span><i class="fas fa-heart" style="color: #fb866a;"></i> by <a class="app-link" href="http://themes.3rdwavemedia.com" target="_blank">Xiaoying Riley</a> for developers</small>
		       
		    </div>
</footer><!--//app-footer-->
	    
    </div><!--//app-wrapper-->    					

      
    <script src="assets/plugins/popper.min.js"></script>
    <script src="assets/plugins/bootstrap/js/bootstrap.min.js"></script>  

    <script src="assets/plugins/chart.js/chart.min.js"></script> 
    <script src="assets/js/index-charts.js"></script> 
    
    <script src="assets/js/app.js"></script> 
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        var currentLocation = location.href; 
        var menuItems = document.querySelectorAll('.app-menu .nav-link');
        
        menuItems.forEach(function (item) {
            if (currentLocation.indexOf(item.href) > -1) {
                item.classList.add('active');
            }
        });
    });
    </script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
    const openButton = document.getElementById('sidepanel-toggler');
    const closeButton = document.getElementById('sidepanel-close');
    const sidepanel = document.getElementById('app-sidepanel');
    const sidepanelDrop = document.getElementById('sidepanel-drop');

    openButton.addEventListener('click', function(e) {
        e.preventDefault();
        sidepanel.classList.add('active');
    });
    closeButton.addEventListener('click', function(e) {
        e.preventDefault();
        sidepanel.classList.remove('active');
    });
    sidepanelDrop.addEventListener('click', function() {
        sidepanel.classList.remove('active');
    });
    });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/sweetalert/dist/sweetalert.min.js"></script>
    <?php if ($this->session->flashdata('pesan_sukses')): ?>
    <script>swal("Berhasil!", "<?php echo $this->session->flashdata('pesan_sukses'); ?>", "success");</script>
    <?php endif ?>

    <?php if ($this->session->flashdata('pesan_gagal')): ?>
    <script>swal("Gagal!", "<?php echo $this->session->flashdata('pesan_gagal'); ?>", "error");</script>
    <?php endif ?>
</body>
</html> 