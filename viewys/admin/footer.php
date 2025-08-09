		<!-- content-wrapper ends -->
	</div>
	<!-- main-panel ends -->
	</div>
	<!-- page-body-wrapper ends -->
</div>
<div id="snackbar"></div>
<!-- container-scroller -->
<!-- inject:js -->
<script src="<?php echo assets(); ?>js/off-canvas.js"></script>
<script src="<?php echo assets(); ?>js/hoverable-collapse.js"></script>
<script src="<?php echo assets(); ?>js/template.js"></script>
<!-- endinject -->
<script>
$('.prevent').on('keydown', function ( event ) {
	if (event.keyCode === 13) {
		return false;
	}
});
function snackbar(message) {
	var x = document.getElementById("snackbar");
	jQuery('#snackbar').html(message);
	x.className = "show";
	setTimeout(function() { x.className = x.className.replace("show", ""); }, 3000);
}
function cancel_page(page_name) {
	/* var r = confirm('Are you sure want to cancel this page ?'); 
	if(r) */ window.location.href='<?php echo site_url(ADMIN.'/'); ?>'+page_name;
}
let tagArr = document.getElementsByTagName("input");
for (let i = 0; i < tagArr.length; i++) {
	tagArr[i].autocomplete = 'off';
}
</script>
</body>
</html>