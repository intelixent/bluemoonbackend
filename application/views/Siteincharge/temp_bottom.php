       <footer class="footer">
                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-sm-6">
                                <script>document.write(new Date().getFullYear())</script> © Bluemoon.
                            </div>
                            <div class="col-sm-6">
                                <div class="text-sm-right d-none d-sm-block">
                                    Crafted with <i class="mdi mdi-heart text-danger"></i> by Intelixent It Solutions
                                </div>
                            </div>
                        </div>
                    </div>
                </footer>
        
        </div>
            <!-- end main content-->

        </div>
        <!-- END layout-wrapper -->


    <?php 
	$this->load->view($role.'/core/js');
	$this->load->view('change_password_modal');
	?>
