<?php
include("./config/connect.php");
include("./include/header.php");
?>

<div class="container-fluid px-4">
    <h4 class="mt-4">View Orders</h4>

    <div class="card mt-4 shadow-sm border-0">
        <div class="card-header d-flex justify-content-between align-items-center bg-white">
            <h5 class="mb-0">View Orders</h5>
            <input type="text" id="searchInput" class="form-control w-25" placeholder="Search orders...">
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="bg-light">
                        <tr>
                            <th>ORDER</th>
                            <th>PRODUCT</th>
                            <th>IMAGE</th>
                            <th>TOTAL</th>
                            <th>PAYMENT STATUS</th>
                            <th>FULFILLMENT STATUS</th>
                            <th>DELIVERY TYPE</th>
                            <th>DATE</th>
                        </tr>
                    </thead>
                    <tbody id="customerTable">
                        
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer bg-white text-center">
            <nav>
                <ul class="pagination justify-content-center mb-0">
                    <li class="page-item disabled"><a class="page-link" href="#">Previous</a></li>
                    <li class="page-item active"><a class="page-link" href="#">1</a></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">Next</a></li>
                </ul>
            </nav>
        </div>
    </div>
</div>

<script>
    document.getElementById('searchInput').addEventListener('keyup', function() {
        let filter = this.value.toLowerCase();
        let rows = document.querySelectorAll('#customerTable tr');
        rows.forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(filter) ? '' : 'none';
        });
    });
</script>

<style>
    table tbody tr:hover {
        background-color: #f8f9fa;
    }

    .table th,
    .table td {
        vertical-align: middle;
    }

    .badge {
        font-size: 0.85rem;
        padding: 0.35em 0.6em;
        border-radius: 0.35rem;
    }
</style>