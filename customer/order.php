    <?php include("./includes/header.php") ?>

    <div class="order-page py-5 w-100">
        <div class="container">
            <div class="flex space-between align-center">
                <div class="comman-heading">
                    <h4>Order #234 Status</h4>
                    <h6>Payment Via <a href="#">cash on delivery</a>, Nov 12, 2021, 8:54AM</h6>
                </div>
                <div class="btn support-btn"><i class="fa fa-phone mr-1"></i>+91 9536491409</div>
            </div>
            <div class="row flex space-between mt-2">
                <div class="col w-50">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d56067.815860641764!2d77.2682955!3d28.562600349999997!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sB-4!5e0!3m2!1sen!2sin!4v1756118403527!5m2!1sen!2sin"
                        width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>

                <div class="order-timeline timeline w-50">
                    <div class="timeline-status status completed">
                        <div class="status-info info">
                            <h6>23 August, 2023</h6>
                            <p>10:30 AM</p>
                        </div>
                        <div class="status-line"></div>
                        <div class="status-content content">
                            <h6>Order is processing</h6>
                            <p>Your package is ready for the seller to prepare.</p>
                        </div>
                    </div>
                    <div class="timeline-status status completed">
                        <div class="status-info info">
                            <h6>25 August, 2023</h6>
                            <p>11:30 AM</p>
                        </div>
                        <div class="status-line"></div>
                        <div class="status-content content">
                            <h6>Picked Up</h6>
                            <p>Your package has been picked up from the seller.</p>
                        </div>
                    </div>
                    <div class="timeline-status status in-progress">
                        <div class="status-info info">
                            <h6>27 August, 2023</h6>
                            <p>6:30 AM</p>
                        </div>
                        <div class="status-line"></div>
                        <div class="status-content content">
                            <h6>Ready to Ship</h6>
                            <p>Your package is now ready to be shipped.</p>
                        </div>
                    </div>
                    <div class="timeline-status status pending">
                        <div class="status-info info">
                            <h6>Estimated time</h6>
                            <p>29 August, 2023</p>
                        </div>
                        <div class="status-line"></div>
                        <div class="status-content content">
                            <h6>Shipped</h6>
                            <p>Pending</p>
                        </div>
                    </div>
                    <div class="timeline-status status pending">
                        <div class="status-info info">
                            <p>Estimated time</p>
                            <span>30 August, 2023</span>
                        </div>
                        <div class="status-line"></div>
                        <div class="status-content content">
                            <h6>Delivered</h6>
                            <p>Pending</p>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <?php include("./includes/footer.php") ?>