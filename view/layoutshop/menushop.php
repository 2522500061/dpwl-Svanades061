<!-- Navbar Start -->
    <div class="container-fluid mb-0">
        <div class="row border-top px-xl-5">
           
            <div class="col-lg-9">
                <nav class="navbar navbar-expand-lg bg-light navbar-light py-3 py-lg-0 px-0">
                    <a href="" class="text-decoration-none d-block d-lg-none">
                        <h1 class="m-0 display-5 font-weight-semi-bold"><span class="text-info font-weight-bold border px-3 mr-1">E</span>Shopper</h1>
                    </a>
                    <button type="button" class="navbar-toggler" data-toggle="collapse" data-target="#navbarCollapse">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse justify-content-between" id="navbarCollapse">
                        <div class="navbar-nav mr-auto py-0">
                            <a href="index.html" class="nav-item nav-link active">Home</a>
                            <a href="shop.html" class="nav-item nav-link">Shop</a>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Categories</a>
                                <div class="dropdown-menu rounded-0 m-0">
                                    <a href="" class="dropdown-item">Shirts</a>
                                    <a href="" class="dropdown-item">Jeans</a>
                                    <a href="" class="dropdown-item">Swimwear</a>
                                    <a href="" class="dropdown-item">Sleepwear</a>
                                </div>
                            </div>
                            <div class="nav-item dropdown">
                                <a href="#" class="nav-link dropdown-toggle" data-toggle="dropdown">Pages</a>
                                <div class="dropdown-menu rounded-0 m-0">
                                    <a href="<?= base_url('c_shop/Cart_C/index') ?>" class="dropdown-item">Shopping Cart</a>
                                    <a href="<?= base_url('c_shop/Bayar_C/DaftarPembayaran') ?>" class="dropdown-item">Pembayaran</a>
                                    <a href="<?= base_url('c_shop/Checkout_C/index') ?>" class="dropdown-item">Checkout</a>
                                </div>
                            </div>
                            <a href="contact.html" class="nav-item nav-link">Contact</a>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </div>
    <!-- Navbar End -->
         <!-- Back to Top -->
    <a href="#" class="btn btn-primary back-to-top"><i class="fa fa-angle-double-up"></i></a>

    <!-- JavaScript Libraries -->
    <script src="<?= base_url()?>assets/lib/easing/jquery-3.4.1.min.js"></script>
    <script src="<?= base_url()?>assets/lib/easing/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url()?>assets/lib/easing/easing.min.js"></script>
    <script src="<?= base_url()?>assets/lib/owlcarousel/owl.carousel.min.js"></script>

    <!-- Contact Javascript File -->
    <script src="mail/jqBootstrapValidation.min.js"></script>
    <script src="mail/contact.js"></script>

    <!-- Template Javascript -->
    <script src="<?= base_url() ?>assets/js/main.js"></script>